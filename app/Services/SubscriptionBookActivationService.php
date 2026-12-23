<?php

namespace App\Services;

use App\Mail\SubscriptionPurchaseMail;
use App\Models\Book;
use App\Models\BookAccess;
use App\Models\Subscription;
use App\Models\SubscriptionBook;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SubscriptionBookActivationService
{
    public function activate(Subscription $subscription, array $bookIds): void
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