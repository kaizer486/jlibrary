<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookAccess;
use App\Services\BookPageRenderer;
use App\Services\Watermarker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookPageController extends Controller
{
    public function __construct(
        protected BookPageRenderer $renderer,
        protected Watermarker $watermarker
    ) {}

    public function show(Request $request, $bookId, $page)
    {
        $user = Auth::user();
        $book = Book::find($bookId);
        if (!$book) abort(404);

        // Access + PIN checks for paid books
        if ($book->isPaidItem()) {
            if (!$book->userHasAccess($user->id)) {
                abort(403, 'Purchase required.');
            }

            if (!session("pin_verified.{$book->id}", false)) {
                abort(403, 'PIN not verified.');
            }

            $access = BookAccess::where('user_id', $user->id)
                ->where('book_id', $book->id)->first();

            if ($access && $access->isExpired()) {
                abort(403, 'Access expired.');
            }
        }

        $total = $this->renderer->ensureRendered($book);
        if ($total === 0) abort(404, 'Book could not be rendered.');

        $page = (int) $page;
        if ($page < 1 || $page > $total) abort(404);

        $path = $this->renderer->pagePath($book, $page);
        if (!$path) abort(404);

        // Watermark (for paid books only — free books can serve unmarked)
        if ($book->isPaidItem()) {
            $bytes = $this->watermarker->apply(
                $path,
                $user->full_name ?? $user->name ?? 'Reader',
                $user->id
            );

            return response($bytes, 200, [
                'Content-Type'  => 'image/jpeg',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            ]);
        }

        return response()->file($path, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function meta($bookId)
    {
        $book = Book::find($bookId);
        if (!$book) abort(404);

        $total = $this->renderer->ensureRendered($book);

        return response()->json(['total_pages' => $total]);
    }
}