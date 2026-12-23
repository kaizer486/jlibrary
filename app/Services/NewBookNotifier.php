<?php

namespace App\Services;

use App\Mail\BookAccessMail;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewBookNotifier
{
    public function notify(Book $book): void
    {
        // Hibernation switch: new-book emails stay off until explicitly enabled.
        if (!filter_var(env('NEW_BOOK_NOTIFICATIONS_ENABLED', false), FILTER_VALIDATE_BOOLEAN)) {
            return;
        }

        if ($book->status !== 'approved') {
            return;
        }

        $query = User::query()
            ->where('notify_new_books', true)
            ->where('email_is_placeholder', false)
            ->whereNull('deleted_at')
            ->whereNotNull('email');

        if ($book->uploaded_by) {
            $query->where('id', '!=', $book->uploaded_by);
        }

        if ($book->institution_id) {
            // Institution members only
            $query->where(function ($q) use ($book) {
                $q->where('institution_id', $book->institution_id)
                  ->orWhereHas('institutions', function ($iq) use ($book) {
                      $iq->where('institution_id', $book->institution_id);
                  });
            });
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            return;
        }

        $cover = method_exists($book, 'getCoverUrl') ? $book->getCoverUrl() : null;

        foreach ($users as $user) {
            try {
                Mail::to($user->email)->queue(new BookAccessMail(
                    $user->full_name,
                    $book->title,
                    $book->author ?? 'Unknown Author',
                    $book->total_pages ?? 0,
                    $book->downloads ?? 0,
                    $book->description ?? '',
                    $book->id,
                    $cover
                ));
            } catch (\Throwable $e) {
                Log::error('New book notification queue failed', [
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}