<?php

namespace App\Services;

use App\Models\Institution;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Replaces the old SubscriptionService / PaymentService for institution subscriptions.
 * PesaPal is the only payment method.
 */
class SubscriptionPaymentService
{
    protected ?PesapalService $pesapal = null;

    /**
     * Resolved lazily: PesapalService contacts PesaPal (token + IPN registration)
     * when it is constructed, and the subscription pages should not wait on that.
     */
    protected function pesapal(): PesapalService
    {
        return $this->pesapal ??= app(PesapalService::class);
    }

    // ==========================================
    // START A PAYMENT
    // ==========================================

    /**
     * @return array{success:bool, redirect_url?:string, subscription?:Subscription, message?:string}
     */
    public function initiate(
        User $user,
        Institution $institution,
        SubscriptionPlan $plan,
        string $period
    ): array {
        $amount = $plan->getPriceForPeriod($period);

        if ($amount < 1) {
            return ['success' => false, 'message' => 'This plan has no price for the selected period.'];
        }

        // 1) Reuse the institution's pending subscription (no pile of duplicates)
        //    and create a fresh payment attempt.
        [$subscription, $payment] = DB::transaction(function () use ($institution, $plan, $period, $amount) {
            $subscription = Subscription::forInstitution($institution->id)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $attributes = [
                'subscribable_type'          => Institution::class,
                'subscribable_id'            => $institution->id,
                'institution_id'             => $institution->id,
                'plan'                       => $plan->slug,
                'amount'                     => $amount,
                'status'                     => 'pending',
                'payment_status'             => 'pending',
                'payment_method'             => 'pesapal',
                'billing_period'             => $period,
                'auto_renew'                 => false, // PesaPal does not charge automatically
                'mpesa_response_description' => null,
            ];

            if ($subscription) {
                $subscription->update($attributes);
            } else {
                $subscription = Subscription::create($attributes);
            }

            $payment = SubscriptionPayment::create([
                'subscription_id' => $subscription->id,
                'invoice_number'  => SubscriptionPayment::generateInvoiceNumber(),
                'amount'          => $amount,
                'currency'        => 'TZS',
                'status'          => 'pending',
                'payment_method'  => 'pesapal',
                'notes'           => json_encode(['plan' => $plan->slug, 'period' => $period]),
            ]);

            return [$subscription, $payment];
        });

        // 2) Submit the order to PesaPal (outside the DB transaction).
        try {
            $result = $this->pesapal()->submitOrder([
                'id'              => $payment->invoice_number,
                'currency'        => 'TZS',
                'amount'          => $amount,
                'description'     => Str::limit("JLibrary {$plan->name} plan - {$plan->getPeriodLabel($period)}", 95, ''),
                'callback_url'    => route('pesapal.callback'),
                'billing_address' => $this->pesapal()->buildBillingAddress($user),
            ]);
        } catch (Throwable $e) {
            report($e);
            $result = ['success' => false, 'message' => 'Could not reach PesaPal. Please try again.'];
        }

        if (!empty($result['success']) && !empty($result['redirect_url']) && !empty($result['order_tracking_id'])) {
            $payment->update(['transaction_reference' => $result['order_tracking_id']]);
            $subscription->markPaymentPending($result['order_tracking_id'], 'pesapal');

            return [
                'success'      => true,
                'redirect_url' => $result['redirect_url'],
                'subscription' => $subscription,
            ];
        }

        Log::error('PesaPal subscription order failed', ['payment_id' => $payment->id, 'result' => $result]);

        $message = $result['message'] ?? 'Could not start the PesaPal payment. Please try again.';
        $this->failPayment($payment, $message);

        return ['success' => false, 'message' => $message];
    }

    // ==========================================
    // FINISH A PAYMENT (callback / IPN / polling / cron all end up here)
    // ==========================================

    /**
     * Used by the PesaPal return URL and IPN. Both identifiers must belong to
     * the SAME payment, so one user's tracking id can never confirm another
     * user's payment.
     */
    public function finalizeByReference(?string $trackingId, ?string $merchantReference): ?SubscriptionPayment
    {
        if (!$trackingId && !$merchantReference) {
            return null;
        }

        $query = SubscriptionPayment::query();

        if ($merchantReference) {
            $query->where('invoice_number', $merchantReference);
        } else {
            $query->where('transaction_reference', $trackingId);
        }

        $payment = $query->first();

        if (!$payment) {
            Log::warning('PesaPal callback for unknown subscription payment', [
                'tracking_id' => $trackingId,
                'reference'   => $merchantReference,
            ]);

            return null;
        }

        if ($trackingId && $payment->transaction_reference && $payment->transaction_reference !== $trackingId) {
            Log::warning('PesaPal callback tracking id does not match payment', [
                'payment_id' => $payment->id,
                'tracking_id' => $trackingId,
            ]);

            return null;
        }

        return $this->refresh($payment);
    }

    /**
     * Ask PesaPal for the real status of a pending payment and apply it.
     */
    public function refresh(SubscriptionPayment $payment): SubscriptionPayment
    {
        if (!$payment->isPending() || !$payment->transaction_reference) {
            return $payment;
        }

        try {
            $result = $this->pesapal()->getOrderStatus($payment->transaction_reference);
        } catch (Throwable $e) {
            report($e);

            return $payment;
        }

        if (empty($result['success'])) {
            return $payment;
        }

        $rawStatus = (string) ($result['status'] ?? '');

        // Defence in depth: never activate on a payment smaller than what we asked for.
        if ($this->mapStatus($rawStatus) === 'paid') {
            $paidAmount = (float) ($result['amount'] ?? 0);

            if ($paidAmount > 0 && $paidAmount + 0.01 < (float) $payment->amount) {
                Log::error('PesaPal paid amount is lower than expected', [
                    'payment_id' => $payment->id,
                    'expected'   => (float) $payment->amount,
                    'paid'       => $paidAmount,
                ]);

                return $payment;
            }
        }

        return match ($this->mapStatus($rawStatus)) {
            'paid'   => $this->completePayment($payment, $payment->transaction_reference),
            'failed' => $this->failPayment($payment, 'Payment ' . strtolower($rawStatus) . ' on PesaPal.'),
            default  => $payment,
        };
    }

    protected function mapStatus(string $status): string
    {
        return match (strtoupper(trim($status))) {
            'COMPLETED', 'SUCCESS'                => 'paid',
            'FAILED', 'INVALID', 'REVERSED'       => 'failed',
            default                               => 'pending',
        };
    }

    /**
     * Idempotent: row-locks the payment and the subscription, so the callback,
     * the IPN and the cron job can run at the same time without double-activating.
     */
    protected function completePayment(SubscriptionPayment $payment, string $trackingId): SubscriptionPayment
    {
       $result = DB::transaction(function () use ($payment, $trackingId) {
            $locked = SubscriptionPayment::whereKey($payment->id)->lockForUpdate()->first();

            if (!$locked || $locked->isPaid()) {
                return $locked ?? $payment;
            }

            $subscription = Subscription::whereKey($locked->subscription_id)->lockForUpdate()->first();

            if (!$subscription) {
                Log::error('Paid subscription payment without subscription', ['payment_id' => $locked->id]);

                return $locked;
            }

            // Apply what was actually paid for (snapshot taken when the attempt started).
            $meta   = $locked->meta();
            $period = $meta['period'] ?? $subscription->billing_period ?? 'monthly';

            if ($subscription->status === 'active' && $subscription->ends_at && $subscription->ends_at->isFuture()) {
                // Two attempts on the same subscription both succeeded: add the time, never lose it.
                $periodStart = $subscription->ends_at->copy();
                $subscription->extendBy($period);
            } else {
                $subscription->plan           = $meta['plan'] ?? $subscription->plan;
                $subscription->billing_period = $period;
                $subscription->amount         = $locked->amount;
                $subscription->payment_method = 'pesapal';
                $subscription->markPaymentSuccess($trackingId);
                $periodStart = $subscription->starts_at;
            }

            $locked->billing_period_start = $periodStart?->toDateString();
            $locked->billing_period_end   = $subscription->ends_at?->toDateString();
            $locked->save();
            $locked->markAsPaid($trackingId);

            return $locked;
        });
        
    // Outside the transaction: activate per-book access if applicable
    try {
        $meta = $result->meta();

        if (!empty($meta['book_ids']) && is_array($meta['book_ids'])) {
            $subscription = Subscription::find($result->subscription_id);
            if ($subscription) {
               app(\App\Services\SubscriptionBookActivationService::class)
    ->activate($subscription, $meta['book_ids'], $result->id);
            }
        } else {
            // Plan-based subscription extended/renewed → extend existing subscription-book accesses
            $subscription = Subscription::find($result->subscription_id);
            if ($subscription) {
                app(\App\Services\SubscriptionBookActivationService::class)
                    ->extendAccess($subscription);
            }
        }
    } catch (\Throwable $e) {
        \Log::error('Subscription book activation failed', [
            'payment_id' => $result->id,
            'error' => $e->getMessage(),
        ]);
        if (!empty($meta['book_ids']) && is_array($meta['book_ids'])) {
    $subscription = Subscription::find($result->subscription_id);
    if ($subscription) {
       app(\App\Services\SubscriptionBookActivationService::class)
    ->activate($subscription, $meta['book_ids'], $result->id);
    }
}
    }

    return $result;
    }

    public function failPayment(SubscriptionPayment $payment, string $reason): SubscriptionPayment
    {
        return DB::transaction(function () use ($payment, $reason) {
            $locked = SubscriptionPayment::whereKey($payment->id)->lockForUpdate()->first();

            if (!$locked || !$locked->isPending()) {
                return $locked ?? $payment;
            }

            $meta = $locked->meta();
            $meta['failure'] = $reason;

            $locked->update(['status' => 'failed', 'notes' => json_encode($meta)]);

            // Only fail the subscription when no other attempt is still in flight.
            $otherPending = SubscriptionPayment::where('subscription_id', $locked->subscription_id)
                ->where('status', 'pending')
                ->exists();

            if (!$otherPending) {
                $subscription = Subscription::whereKey($locked->subscription_id)->lockForUpdate()->first();

                if ($subscription && $subscription->status === 'pending') {
                    $subscription->markPaymentFailed($reason);
                }
            }

            return $locked;
        });
    }

    // ==========================================
    // MAINTENANCE (called by the artisan command)
    // ==========================================

    /**
     * Re-check payments PesaPal never told us about (closed browser, missing IPN)
     * and close attempts that can no longer succeed.
     *
     * @return int number of payments checked
     */
    public function syncPendingPayments(): int
    {
        $checked = 0;

        $toCheck = SubscriptionPayment::where('status', 'pending')
            ->whereNotNull('transaction_reference')
            ->where('created_at', '<=', now()->subMinutes(2))
            ->where('created_at', '>=', now()->subDays(3))
            ->orderBy('id')
            ->limit(200)
            ->get();

        foreach ($toCheck as $payment) {
            $this->refresh($payment);
            $checked++;
        }

        // Order was never submitted to PesaPal.
        SubscriptionPayment::where('status', 'pending')
            ->whereNull('transaction_reference')
            ->where('created_at', '<=', now()->subMinutes(30))
            ->limit(200)
            ->get()
            ->each(fn ($p) => $this->failPayment($p, 'Payment was never started.'));

        // Too old to still be completed.
        SubscriptionPayment::where('status', 'pending')
            ->where('created_at', '<', now()->subDays(3))
            ->limit(200)
            ->get()
            ->each(fn ($p) => $this->failPayment($p, 'Payment timed out.'));

        return $checked;
    }
}
