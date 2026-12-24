<?php

namespace App\Services;

use App\Mail\SubscriptionPurchaseMail;
use App\Models\Book;
use App\Models\BookAccess;
use App\Models\Subscription;
use App\Models\SubscriptionBook;
use App\Models\SubscriptionPaymentSplit;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SubscriptionBookActivationService
{
    public function activate(Subscription $subscription, array $bookIds, ?int $paymentId = null): void
    {
        if (empty($bookIds)) return;

        $user = $subscription->subscribable;
        if (!($user instanceof User)) return;

        $books = Book::whereIn('id', $bookIds)->get();
        if ($books->isEmpty()) return;

        $rowsForEmail = [];
        $expiresAt = $subscription->ends_at ?? now()->addDays(30);

        foreach ($books as $book) {
            $access = BookAccess::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->first();

            if ($access && $access->type === 'purchase' && !$access->expires_at) {
                continue; // user already owns it lifetime
            }

            if ($access) {
                $access->update([
                    'type'            => 'subscription',
                    'subscription_id' => $subscription->id,
                    'expires_at'      => $expiresAt,
                    'failed_attempts' => 0,
                    'locked_until'    => null,
                ]);
                $pin = $access->pin;
            } else {
                $pin = $this->generatePinFor($user->id, $book->id);
                BookAccess::create([
                    'user_id'         => $user->id,
                    'book_id'         => $book->id,
                    'pin'             => $pin,
                    'payment_id'      => null,
                    'subscription_id' => $subscription->id,
                    'type'            => 'subscription',
                    'expires_at'      => $expiresAt,
                ]);
            }

            SubscriptionBook::updateOrCreate(
                ['subscription_id' => $subscription->id, 'book_id' => $book->id],
                ['pin' => $pin]
            );

            $rowsForEmail[] = [
                'title' => $book->title,
                'url'   => route('library.pin', $book->id),
                'pin'   => $pin,
            ];
        }

        // Commission split — credit uploaders + log platform share
        $this->distributeCommission($subscription, $bookIds, $paymentId);

        if (!empty($rowsForEmail) && $user->email) {
            try {
                Mail::to($user->email)->send(new SubscriptionPurchaseMail(
                    $user->full_name ?? $user->name ?? 'Reader',
                    $subscription,
                    $rowsForEmail
                ));
            } catch (\Throwable $e) {
                Log::error('Subscription purchase email failed', [
                    'subscription_id' => $subscription->id,
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    public function extendAccess(Subscription $subscription): void
    {
        if (!$subscription->ends_at) return;

        BookAccess::where('subscription_id', $subscription->id)
            ->update(['expires_at' => $subscription->ends_at]);
    }

    /**
     * Calculate + apply the commission split for each book in the subscription:
     *   - uploader_share → credited to uploader's wallet + Transaction log
     *   - platform_share → recorded (stays with superadmin's PesaPal account)
     *   - remainder → recorded (unallocated — stays with platform)
     */
    private function distributeCommission(Subscription $subscription, array $bookIds, ?int $paymentId): void
    {
        try {
            $commissionService = app(SubscriptionCommissionService::class);
            $period = $subscription->billing_period ?? 'monthly';
            $split = $commissionService->splitForSubscription($bookIds, $period);

            foreach ($split['per_book'] as $row) {
                SubscriptionPaymentSplit::create([
                    'subscription_payment_id' => $paymentId,
                    'subscription_id' => $subscription->id,
                    'book_id' => $row['book_id'],
                    'uploader_id' => $row['uploader_id'],
                    'book_amount' => $row['book_amount'],
                    'uploader_commission_percent' => $row['uploader_pct'],
                    'platform_commission_percent' => $row['platform_pct'],
                    'uploader_amount' => $row['uploader_amount'],
                    'platform_amount' => $row['platform_amount'],
                    'remainder_amount' => $row['remainder_amount'],
                    'uploader_credited_at' => ($row['uploader_amount'] > 0 ? now() : null),
                ]);

                // Credit uploader's wallet
                if ($row['uploader_id'] && $row['uploader_amount'] > 0) {
                    $uploader = User::find($row['uploader_id']);
                    if ($uploader) {
                        $uploader->increment('wallet_balance', $row['uploader_amount']);
                        $freshBalance = $uploader->fresh()->wallet_balance;

                        Transaction::create([
                            'user_id' => $uploader->id,
                            'type' => 'credit',
                            'amount' => $row['uploader_amount'],
                            'balance_after' => $freshBalance,
                            'description' => 'Subscription income — ' . ($row['book_title'] ?? 'Book'),
                            'reference' => 'SUB_' . $subscription->id . '_' . $row['book_id'],
                            'status' => 'completed',
                            'method' => 'subscription',
                            'payable_type' => Book::class,
                            'payable_id' => $row['book_id'],
                        ]);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::error('Subscription commission split failed', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function generatePinFor(int $userId, int $bookId): string
    {
        for ($i = 0; $i < 20; $i++) {
            $pin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

            $taken = BookAccess::where('user_id', $userId)
                ->where('pin', $pin)
                ->where('book_id', '!=', $bookId)
                ->exists();

            if (!$taken) return $pin;
        }

        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }
}