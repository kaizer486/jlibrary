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

    /** Maximum uploader % allowed given the platform % */
    public function maxUploaderPercent(): float
    {
        return max(0, 100 - $this->platformPercent());
    }

    /**
     * Calculate the split for a single book at a given period.
     * Returns: ['uploader_amount' => ..., 'platform_amount' => ..., 'remainder_amount' => ..., 'uploader_pct' => ..., 'platform_pct' => ...]
     */
    public function splitFor(Book $book, float $bookAmount): array
    {
        $platformPct = $this->platformPercent();
        $uploaderPct = (float) ($book->subscription_commission_percent ?? 0);

        // Defensive: cap uploader % so it + platform <= 100
        $maxUploader = 100 - $platformPct;
        if ($uploaderPct > $maxUploader) {
            $uploaderPct = $maxUploader;
        }

        $uploaderAmount  = round($bookAmount * $uploaderPct / 100, 2);
        $platformAmount  = round($bookAmount * $platformPct / 100, 2);
        $remainderAmount = round($bookAmount - $uploaderAmount - $platformAmount, 2);

        return [
            'uploader_pct'    => $uploaderPct,
            'platform_pct'    => $platformPct,
            'uploader_amount' => $uploaderAmount,
            'platform_amount' => $platformAmount,
            'remainder_amount'=> $remainderAmount,
        ];
    }

    /**
     * Split for a full subscription — sums across books.
     * Returns: ['uploader_amount' => sum, 'platform_amount' => sum, 'remainder_amount' => sum, 'per_book' => [...]]
     */
    public function splitForSubscription(array $bookIds, string $period): array
    {
        $books = Book::whereIn('id', $bookIds)->get();
        $total = [
            'uploader_amount' => 0,
            'platform_amount' => 0,
            'remainder_amount' => 0,
            'per_book' => [],
        ];

        foreach ($books as $book) {
            $bookAmount = method_exists($book, 'subscriptionPriceForPeriod')
                ? $book->subscriptionPriceForPeriod($period)
                : 0;

            if ($bookAmount <= 0) continue;

            $split = $this->splitFor($book, $bookAmount);
            $total['uploader_amount'] += $split['uploader_amount'];
            $total['platform_amount'] += $split['platform_amount'];
            $split['remainder_amount'] += $split['remainder_amount'];
            $total['per_book'][] = array_merge($split, [
                'book_id' => $book->id,
                'book_title' => $book->title,
                'uploader_id' => $book->uploaded_by,
                'book_amount' => $bookAmount,
            ]);
        }

        // Recompute totals from per_book to fix the earlier bug (remainder not summed)
        $total['uploader_amount'] = 0;
        $total['platform_amount'] = 0;
        $total['remainder_amount'] = 0;
        foreach ($total['per_book'] as $row) {
            $total['uploader_amount'] += $row['uploader_amount'];
            $total['platform_amount'] += $row['platform_amount'];
            $total['remainder_amount'] += $row['remainder_amount'];
        }
        $total['uploader_amount'] = round($total['uploader_amount'], 2);
        $total['platform_amount'] = round($total['platform_amount'], 2);
        $total['remainder_amount'] = round($total['remainder_amount'], 2);

        return $total;
    }
}