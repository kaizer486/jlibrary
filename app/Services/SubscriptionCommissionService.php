<?php

namespace App\Services;

use App\Models\Book;
use App\Models\SubscriptionSetting;

class SubscriptionCommissionService
{
    public const SETTING_KEY = 'superadmin_commission_percent';

    /** Super admin's global platform commission % */
    public function platformPercent(): float
    {
        return (float) SubscriptionSetting::get(self::SETTING_KEY, 20);
    }

    public function setPlatformPercent(float $value): void
    {
        SubscriptionSetting::set(self::SETTING_KEY, max(0, min(100, $value)));
    }

    /** Maximum uploader % allowed given the platform % — this IS the uploader's share now */
    public function maxUploaderPercent(): float
    {
        return max(0, 100 - $this->platformPercent());
    }

    /**
     * Calculate the split for a single book at a given period.
     *
     * Superadmin controls the split (platform % from subscription_settings).
     * The uploader always gets the remainder (100 - platform %). The author
     * only sets the book's subscription_price, never the split.
     */
    public function splitFor(Book $book, float $bookAmount): array
    {
        $platformPct = $this->platformPercent();
        $uploaderPct = $this->maxUploaderPercent(); // 100 - platformPct

        $uploaderAmount  = round($bookAmount * $uploaderPct / 100, 2);
        $platformAmount  = round($bookAmount * $platformPct / 100, 2);
        $remainderAmount = round($bookAmount - $uploaderAmount - $platformAmount, 2);

        return [
            'uploader_pct'     => $uploaderPct,
            'platform_pct'     => $platformPct,
            'uploader_amount'  => $uploaderAmount,
            'platform_amount'  => $platformAmount,
            'remainder_amount' => $remainderAmount,
        ];
    }

    /**
     * Split for a full subscription — sums across books.
     */
    public function splitForSubscription(array $bookIds, string $period): array
    {
        $books = Book::whereIn('id', $bookIds)->get();
        $total = [
            'uploader_amount'  => 0,
            'platform_amount'  => 0,
            'remainder_amount' => 0,
            'per_book'         => [],
        ];

        foreach ($books as $book) {
            $bookAmount = method_exists($book, 'subscriptionPriceForPeriod')
                ? $book->subscriptionPriceForPeriod($period)
                : 0;

            if ($bookAmount <= 0) continue;

            $split = $this->splitFor($book, $bookAmount);

            $total['per_book'][] = array_merge($split, [
                'book_id'      => $book->id,
                'book_title'   => $book->title,
                'uploader_id'  => $book->uploaded_by,
                'book_amount'  => $bookAmount,
            ]);
        }

        foreach ($total['per_book'] as $row) {
            $total['uploader_amount']  += $row['uploader_amount'];
            $total['platform_amount']  += $row['platform_amount'];
            $total['remainder_amount'] += $row['remainder_amount'];
        }

        $total['uploader_amount']  = round($total['uploader_amount'], 2);
        $total['platform_amount']  = round($total['platform_amount'], 2);
        $total['remainder_amount'] = round($total['remainder_amount'], 2);

        return $total;
    }
}