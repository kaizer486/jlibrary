<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Services\SubscriptionPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class SubscriptionController extends Controller
{
    public function __construct(protected SubscriptionPaymentService $payments)
    {
    }

    // ==========================================
    // PAGES
    // ==========================================

    /**
     * PATH: GET /institution/subscription
     */
    public function index()
    {
        $institution = $this->institutionOrFail();

        $activeSubscription = $this->currentSubscription($institution);

        $lastExpired = $activeSubscription
            ? null
            : Subscription::forInstitution($institution->id)->expired()->orderByDesc('ends_at')->first();

        $stats = $this->buildStats($activeSubscription, $lastExpired);

        $history = Subscription::forInstitution($institution->id)
            ->latest()
            ->limit(10)
            ->get();

        $plans = SubscriptionPlan::active()->orderBy('sort_order')->get();

        // Payment still waiting for PesaPal confirmation (shown as a notice).
        $pendingSubscription = Subscription::forInstitution($institution->id)
            ->where('status', 'pending')
            ->whereHas('payments', fn ($q) => $q->where('status', 'pending')->whereNotNull('transaction_reference'))
            ->latest('id')
            ->first();

        // Prices + real discounts for the modal (all computed from the DB).
        $pricing = $plans->mapWithKeys(fn (SubscriptionPlan $plan) => [
            $plan->slug => [
                'name'    => $plan->name,
                'periods' => collect(Subscription::PERIOD_MONTHS)
                    ->map(fn ($months, $period) => [
                        'price'    => $plan->getPriceForPeriod($period),
                        'discount' => $plan->discountPercent($period),
                    ])
                    ->all(),
            ],
        ])->all();

        return view('institution.subscription.index', compact(
            'institution',
            'activeSubscription',
            'history',
            'plans',
            'stats',
            'pricing',
            'pendingSubscription'
        ));
    }

    /**
     * PATH: GET /institution/subscription/history
     */
    public function history()
    {
        $institution = $this->institutionOrFail();

        $history = Subscription::forInstitution($institution->id)
            ->with('payments')
            ->latest()
            ->paginate(20);

        return view('institution.subscription.history', compact('institution', 'history'));
    }

    // ==========================================
    // PAYMENT (PesaPal only)
    // ==========================================

    /**
     * PATH: POST /institution/subscription/initiate-payment
     */
    public function initiatePayment(Request $request)
    {
        $validated = $request->validate([
            'plan'   => ['required', 'string', Rule::exists('subscription_plans', 'slug')->where('is_active', true)],
            'period' => ['required', Rule::in(array_keys(Subscription::PERIOD_MONTHS))],
            'terms'  => ['accepted'],
        ]);

        $institution = $this->institutionOrFail();

        if ($this->currentSubscription($institution)) {
            return redirect()->route('institution.subscription.index')
                ->with('error', 'You already have an active subscription.');
        }

        $plan = SubscriptionPlan::active()->where('slug', $validated['plan'])->firstOrFail();

        $result = $this->payments->initiate(auth()->user(), $institution, $plan, $validated['period']);

        if (!$result['success']) {
            return redirect()->route('institution.subscription.index')
                ->with('error', $result['message'] ?? 'Payment initiation failed.');
        }

        return redirect()->away($result['redirect_url']);
    }

    /**
     * PesaPal return URL (browser) AND IPN (server to server).
     * PATH: GET /webhooks/pesapal/callback   (public, no auth)
     */
    public function pesapalCallback(Request $request)
    {
        $trackingId = $request->query('OrderTrackingId');
        $reference  = $request->query('OrderMerchantReference');
        $isIpn      = $request->query('OrderNotificationType') === 'IPNCHANGE';

        $payment = null;
        $failed  = false;

        try {
            $payment = $this->payments->finalizeByReference($trackingId, $reference);
        } catch (Throwable $e) {
            report($e);
            $failed = true;
        }

        if ($isIpn) {
            return response()->json([
                'orderNotificationType'  => 'IPNCHANGE',
                'orderTrackingId'        => $trackingId,
                'orderMerchantReference' => $reference,
                'status'                 => $failed ? 500 : 200,
            ]);
        }

        if (!$payment) {
            return redirect()->route('institution.subscription.index')
                ->with('error', 'We could not match this payment. If money was deducted, it will be applied automatically.');
        }

        return redirect()->route('institution.subscription.payment-status', $payment->subscription_id);
    }

    /**
     * PATH: GET /institution/subscription/payment-status/{id}
     */
    public function paymentStatus($subscriptionId)
    {
        [$subscription, $payment] = $this->loadAndRefresh($subscriptionId);

        return view('institution.subscription.payment-status', compact('subscription', 'payment'));
    }

    /**
     * Polled by the status page.
     * PATH: GET /institution/subscription/payment-status/{id}/check
     */
    public function paymentCheck($subscriptionId): JsonResponse
    {
        [$subscription] = $this->loadAndRefresh($subscriptionId);

        return response()->json([
            'payment_status' => $subscription->payment_status,
            'is_final'       => $subscription->payment_status !== 'pending',
        ]);
    }

    // ==========================================
    // SUPER ADMIN / CANCEL
    // ==========================================

    /**
     * Manually extend or upgrade (Super Admin only).
     * PATH: POST /institution/subscription/extend
     */
    public function extend(Request $request)
    {
        $validated = $request->validate([
            'plan'   => ['required', Rule::exists('subscription_plans', 'slug')],
            'period' => ['required', Rule::in(array_keys(Subscription::PERIOD_MONTHS))],
        ]);

        $institution = $this->institutionOrFail();

        if (!auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Only Super Admin can manually extend subscriptions.');
        }

        $plan   = SubscriptionPlan::where('slug', $validated['plan'])->firstOrFail();
        $period = $validated['period'];
        $amount = $plan->getPriceForPeriod($period);

        $subscription = DB::transaction(function () use ($institution, $plan, $period, $amount) {
            // Retire the current live subscription(s); the owner is refreshed afterwards.
            Subscription::forInstitution($institution->id)->active()->update([
                'status'       => 'cancelled',
                'cancelled_at' => now(),
                'auto_renew'   => false,
            ]);

            $endsAt = Subscription::calculateExpiry($period);

            $subscription = Subscription::create([
                'subscribable_type' => Institution::class,
                'subscribable_id'   => $institution->id,
                'institution_id'    => $institution->id,
                'plan'              => $plan->slug,
                'amount'            => $amount,
                'status'            => 'active',
                'payment_status'    => 'paid',
                'payment_method'    => 'admin',
                'starts_at'         => now(),
                'ends_at'           => $endsAt,
                'billing_period'    => $period,
                'auto_renew'        => false,
            ]);

            SubscriptionPayment::create([
                'subscription_id'      => $subscription->id,
                'invoice_number'       => SubscriptionPayment::generateInvoiceNumber(),
                'amount'               => $amount,
                'currency'             => 'TZS',
                'status'               => 'paid',
                'payment_method'       => 'admin',
                'billing_period_start' => now()->toDateString(),
                'billing_period_end'   => $endsAt->toDateString(),
                'paid_at'              => now(),
                'notes'                => json_encode(['plan' => $plan->slug, 'period' => $period, 'manual' => true]),
            ]);

            $subscription->refreshOwner();

            return $subscription;
        });

        return redirect()->route('institution.subscription.index')
            ->with('success', 'Subscription extended successfully! Expires: ' . $subscription->ends_at->format('M d, Y'));
    }

    /**
     * PATH: POST /institution/subscription/cancel
     */
    public function cancel()
    {
        $institution = $this->institutionOrFail();

        $active = $this->currentSubscription($institution);

        if (!$active) {
            return redirect()->route('institution.subscription.index')
                ->with('error', 'No active subscription to cancel.');
        }

        $active->cancel();

        return redirect()->route('institution.subscription.index')
            ->with('warning', 'Subscription has been cancelled.');
    }

    // ==========================================
    // HELPERS
    // ==========================================

    private function institutionOrFail(): Institution
    {
        $institution = auth()->user()?->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        return $institution;
    }

    private function currentSubscription(Institution $institution): ?Subscription
    {
        return Subscription::forInstitution($institution->id)
            ->active()
            ->orderByDesc('ends_at')
            ->first();
    }

    /**
     * Loads a subscription owned by the user's institution (404 otherwise) and,
     * if its latest payment is still pending, asks PesaPal for the real status.
     *
     * @return array{0: Subscription, 1: SubscriptionPayment|null}
     */
    private function loadAndRefresh($subscriptionId): array
    {
        $institution = $this->institutionOrFail();

        $subscription = Subscription::forInstitution($institution->id)->findOrFail($subscriptionId);
        $payment      = $subscription->payments()->latest('id')->first();

        if ($payment && $payment->isPending()) {
            try {
                $this->payments->refresh($payment);
                $subscription->refresh();
                $payment->refresh();
            } catch (Throwable $e) {
                Log::warning('Subscription status refresh failed: ' . $e->getMessage());
            }
        }

        return [$subscription, $payment];
    }

    private function buildStats(?Subscription $active, ?Subscription $lastExpired): array
    {
        if ($active) {
            return [
                'is_active'       => true,
                'is_expired'      => false,
                'days_left'       => $active->daysRemaining(),
                'progress'        => $this->progress($active),
                'status_color'    => 'text-emerald-600',
                'status_label'    => '✅ Active',
                'plan_label'      => $active->getPlanLabel(),
                'plan'            => $active->plan,
                'expires_at'      => $active->ends_at,
                'can_choose_plan' => false,
            ];
        }

        if ($lastExpired) {
            return [
                'is_active'       => false,
                'is_expired'      => true,
                'days_left'       => 0,
                'progress'        => 100,
                'status_color'    => 'text-red-600',
                'status_label'    => '❌ Expired',
                'plan_label'      => $lastExpired->getPlanLabel(),
                'plan'            => $lastExpired->plan,
                'expires_at'      => $lastExpired->ends_at,
                'can_choose_plan' => true,
            ];
        }

        return [
            'is_active'       => false,
            'is_expired'      => false,
            'days_left'       => 0,
            'progress'        => 0,
            'status_color'    => 'text-slate-400',
            'status_label'    => 'No Subscription',
            'plan_label'      => '📘 No Plan',
            'plan'            => null,
            'expires_at'      => null,
            'can_choose_plan' => true,
        ];
    }

    private function progress(Subscription $subscription): int
    {
        $start = $subscription->starts_at?->getTimestamp();
        $end   = $subscription->ends_at?->getTimestamp();

        if (!$start || !$end || $end <= $start) {
            return 0;
        }

        return (int) max(0, min(100, round((time() - $start) / ($end - $start) * 100)));
    }
}
