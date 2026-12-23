<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookAccess;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Carbon;

class BookPinService
{
    public const MAX_ATTEMPTS = 5;
    public const LOCK_MINUTES = 15;

    /**
     * Generate (or return existing) PIN for a user-book pair.
     * Called after a successful purchase.
     */
    public function ensurePinForPurchase(
        User $user,
        Book $book,
        ?Payment $payment = null
    ): BookAccess {
        $existing = BookAccess::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        return BookAccess::create([
            'user_id'   => $user->id,
            'book_id'   => $book->id,
            'pin'       => $this->generateUniquePin($user->id, $book->id),
            'payment_id'=> $payment?->id,
            'type'      => 'purchase',
            'expires_at'=> null, // lifetime
        ]);
    }

    /**
     * Verify a submitted PIN. Handles attempt counting and lockout.
     *
     * @return array{ok:bool, message:string, locked:bool}
     */
    public function verify(BookAccess $access, string $submittedPin): array
    {
        if ($access->isLocked()) {
            $mins = max(1, (int) ceil(now()->diffInMinutes($access->locked_until)));
            return [
                'ok' => false,
                'locked' => true,
                'message' => "Too many attempts. Please try again in {$mins} minute(s).",
            ];
        }

        if ($access->isExpired()) {
            return [
                'ok' => false,
                'locked' => false,
                'message' => 'Your access to this book has expired. Please renew your subscription.',
            ];
        }

        if ($submittedPin === $access->pin) {
            $access->update([
                'failed_attempts' => 0,
                'locked_until'    => null,
            ]);

            return ['ok' => true, 'locked' => false, 'message' => 'Access granted.'];
        }

        $attempts = $access->failed_attempts + 1;
        $lock = null;

        if ($attempts >= self::MAX_ATTEMPTS) {
            $lock = Carbon::now()->addMinutes(self::LOCK_MINUTES);
        }

        $access->update([
            'failed_attempts' => $attempts,
            'locked_until'    => $lock,
        ]);

        return [
            'ok' => false,
            'locked' => $lock !== null,
            'message' => $lock
                ? 'Too many attempts. PIN entry has been locked for ' . self::LOCK_MINUTES . ' minutes.'
                : 'Incorrect PIN. Please try again.',
        ];
    }

    private function generateUniquePin(int $userId, int $bookId): string
    {
        // Avoid collisions with the same user's other books
        for ($i = 0; $i < 20; $i++) {
            $pin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

            $taken = BookAccess::where('user_id', $userId)
                ->where('pin', $pin)
                ->where('book_id', '!=', $bookId)
                ->exists();

            if (!$taken) {
                return $pin;
            }
        }

        // Fallback (extremely unlikely)
        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }
}