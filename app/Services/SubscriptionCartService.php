<?php

namespace App\Services;

use App\Models\Book;

class SubscriptionCartService
{
    public const SESSION_KEY = 'sub_cart';

    /** @return array<int,int> book ids */
    public function ids(): array
    {
        $ids = session(self::SESSION_KEY, []);
        if (!is_array($ids)) return [];
        return array_values(array_unique(array_map('intval', $ids)));
    }

    public function count(): int
    {
        return count($this->ids());
    }

    public function add(int $bookId): void
    {
        $ids = $this->ids();
        if (!in_array($bookId, $ids, true)) {
            $ids[] = $bookId;
        }
        session([self::SESSION_KEY => $ids]);
    }

    public function remove(int $bookId): void
    {
        $ids = array_values(array_filter($this->ids(), fn($id) => $id !== $bookId));
        session([self::SESSION_KEY => $ids]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /** @return \Illuminate\Support\Collection<int, Book> */
    public function books()
    {
        $ids = $this->ids();
        if (empty($ids)) return collect();

        return Book::whereIn('id', $ids)->orderBy('title')->get();
    }

    /**
     * Sum of subscription prices for the given period.
     */
    public function totalForPeriod(string $period): float
    {
        $books = $this->books();
        $total = 0.0;
        foreach ($books as $book) {
            $total += $book->subscriptionPriceForPeriod($period);
        }
        return round($total, 2);
    }
}