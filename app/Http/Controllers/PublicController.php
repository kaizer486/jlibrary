<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Book;
use App\Models\Shelf;
use App\Models\UserBook;
use App\Models\BorrowRequest;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Show public institution library
     */
    public function index($institutionId)
    {
        $institution = Institution::with('books')->findOrFail($institutionId);

        // Main paginated list
        $books = $institution->books()->paginate(12);

        $location = $institution->location;

        // ==========================================
        // POPULAR BOOKS — real views, ordered, top 6
        // ==========================================
        $popularBooks = Book::where('institution_id', $institution->id)
            ->where('status', 'approved')
            ->where('views_count', '>', 0)
            ->orderByDesc('views_count')
            ->limit(6)
            ->get();

        // ==========================================
        // NEW ARRIVALS — last 30 days, newest first, top 6
        // ==========================================
        $recentBooks = Book::where('institution_id', $institution->id)
            ->where('status', 'approved')
            ->where('created_at', '>=', now()->subDays(30))
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        // ==========================================
        // SHELVES — pre-load books so spines render
        // ==========================================
        $shelves = $institution->shelves()->get();

        foreach ($shelves as $shelf) {
            $shelfBooks = Book::where('institution_id', $institution->id)
                ->where('shelf_number', $shelf->code)
                ->where('status', 'approved')
                ->latest()
                ->limit(10)
                ->get();

            $shelf->setRelation('books', $shelfBooks);

            $shelf->books_count = Book::where('institution_id', $institution->id)
                ->where('shelf_number', $shelf->code)
                ->where('status', 'approved')
                ->count();
        }

        $categories = $institution->books()->distinct('category')->pluck('category');

        return view('institution.public.index', compact(
            'institution',
            'books',
            'location',
            'shelves',
            'categories',
            'popularBooks',
            'recentBooks'
        ));
    }

    /**
     * Show a single book from institution
     */
   public function show($institutionId, $identifier)
{
    $institution = Institution::findOrFail($institutionId);

    if (is_numeric($identifier)) {
        $book = Book::where('id', $identifier)
            ->where('institution_id', $institutionId)
            ->firstOrFail();
    } else {
        $book = Book::where('slug', $identifier)
            ->where('institution_id', $institutionId)
            ->firstOrFail();
    }

    // All copies of the same title (normalized) — for the Copies card
    $normalize = fn ($s) => preg_replace('/\s+/u', ' ', strtolower(trim((string) $s)));
    $titleKey  = $normalize($book->title);

    $copies = Book::where('institution_id', $institutionId)
        ->get()
        ->filter(fn ($b) => $normalize($b->title) === $titleKey)
        ->sortBy('book_code')
        ->values();

    // ACCESS CONTROL
    $hasAccess = false;
    $progress  = null;

    if (auth()->check()) {
        if (!$book->isPaidItem()) {
            $hasAccess = true;
        } else {
            $hasAccess = $book->userHasAccess(auth()->id());
        }

        $progress = UserBook::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->first();
    }

    // BORROWING FLAGS — across the whole title (all copies)
    $canBorrow           = $book->isAvailableToBorrow();
    $hasPendingRequest   = false;
    $hasActiveBorrowing  = false;

    if (auth()->check()) {
        $copyIds = $copies->pluck('id');

        $hasPendingRequest = BorrowRequest::whereIn('book_id', $copyIds)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->exists();

        $hasActiveBorrowing = Borrowing::whereIn('book_id', $copyIds)
            ->where('user_id', auth()->id())
            ->where('status', 'borrowed')
            ->exists();
    }

    $book->increment('views_count');

    // Related books — same category, EXCLUDING current title + deduplicated by title
    $relatedBooks = Book::where('institution_id', $institutionId)
        ->where('status', 'approved')
        ->when($book->category, fn ($q) => $q->where('category', $book->category))
        ->get()
        ->filter(fn ($b) => $normalize($b->title) !== $titleKey)
        ->unique(fn ($b) => $normalize($b->title))
        ->take(6)
        ->values();

    return view('institution.public.show', compact(
        'institution',
        'book',
        'copies',
        'relatedBooks',
        'hasAccess',
        'progress',
        'canBorrow',
        'hasPendingRequest',
        'hasActiveBorrowing'
    ));
}

/**
 * Serve / stream the book PDF inline (used by the reader iframe + PDF.js).
 * Paid books → blocked here; use library.stream (which is PIN + device gated).
 * Free books → served inline with Range support.
 */
public function servePdf($institutionId, $bookId)
{
    $institution = Institution::findOrFail($institutionId);
    $book = Book::where('id', $bookId)
        ->where('institution_id', $institutionId)
        ->firstOrFail();

    // Paid books must go through the gated stream route
    if ($book->isPaidItem()) {
        abort(403, 'This book is online reading only.');
    }

    if (!$book->file_path) {
        abort(404, 'File not found.');
    }

    $path = storage_path('app/public/' . $book->file_path);
    if (!is_file($path)) {
        abort(404, 'File not found.');
    }

    // Serve inline with Range support so PDF.js + browser PDF viewers work
    $size = filesize($path);
    $start = 0;
    $end   = $size - 1;

    if (isset($_SERVER['HTTP_RANGE'])) {
        if (preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
            if ($m[1] !== '') $start = (int) $m[1];
            if ($m[2] !== '') $end   = min((int) $m[2], $size - 1);
        }
        header('HTTP/1.1 206 Partial Content');
        header("Content-Range: bytes {$start}-{$end}/{$size}");
        header('Accept-Ranges: bytes');
    } else {
        header('Accept-Ranges: bytes');
    }

    header('Content-Type: application/pdf');
    header('Content-Length: ' . ($end - $start + 1));
    header('Content-Disposition: inline; filename="' . addslashes($book->title) . '.pdf"');
    header('Cache-Control: private, no-store');

    $fp = fopen($path, 'rb');
    fseek($fp, $start);
    $remaining = $end - $start + 1;

    while (!feof($fp) && $remaining > 0 && !connection_aborted()) {
        $chunk = min(8192, $remaining);
        echo fread($fp, $chunk);
        flush();
        $remaining -= $chunk;
    }

    fclose($fp);
    exit;
}

/**
 * Stream institution book PDF for PDF.js (paid = gated, free = open).
 */
public function stream($institutionId, $bookId)
{
    $user = auth()->user();

    $institution = Institution::findOrFail($institutionId);
    $book = Book::where('id', $bookId)
        ->where('institution_id', $institutionId)
        ->firstOrFail();

    if ($book->isPaidItem()) {
        if (!$user || !$book->userHasAccess($user->id)) {
            abort(403, 'Purchase or subscribe required.');
        }
        if (!session("pin_verified.{$book->id}", false)) {
            abort(403, 'PIN not verified.');
        }

        $access = \App\Models\BookAccess::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->first();

        if ($access && $access->isExpired()) {
            abort(403, 'Access expired.');
        }
        if ($access && $access->current_device_token) {
            $token = app(\App\Services\DeviceTrackerService::class)->peekToken(request());
            if ($token && $token !== $access->current_device_token) {
                abort(403, 'Session moved to another device.');
            }
        }
    }

    if (!$book->file_path) abort(404, 'File not found.');

    $path = storage_path('app/public/' . $book->file_path);
    if (!is_file($path)) {
        $path = public_path('media/' . $book->file_path);
    }
    if (!is_file($path)) abort(404, 'File not found.');

    $size = filesize($path);
    $start = 0; $end = $size - 1;

    if (isset($_SERVER['HTTP_RANGE'])) {
        if (preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
            if ($m[1] !== '') $start = (int) $m[1];
            if ($m[2] !== '') $end   = min((int) $m[2], $size - 1);
        }
        header('HTTP/1.1 206 Partial Content');
        header("Content-Range: bytes {$start}-{$end}/{$size}");
        header('Accept-Ranges: bytes');
    } else {
        header('Accept-Ranges: bytes');
    }

    header('Content-Type: application/pdf');
    header('Content-Length: ' . ($end - $start + 1));
    header('Content-Disposition: inline; filename="' . addslashes($book->title) . '.pdf"');
    header('Cache-Control: private, no-store');

    $fp = fopen($path, 'rb');
    fseek($fp, $start);
    $remaining = $end - $start + 1;
    while (!feof($fp) && $remaining > 0 && !connection_aborted()) {
        $chunk = min(8192, $remaining);
        echo fread($fp, $chunk);
        flush();
        $remaining -= $chunk;
    }
    fclose($fp);
    exit;
}

    /**
     * Show shelf books
     */
    public function shelfShow($institutionId, $shelfId)
    {
        $institution = Institution::findOrFail($institutionId);
        $shelf = Shelf::where('id', $shelfId)
            ->where('institution_id', $institutionId)
            ->firstOrFail();

        $books = Book::where('institution_id', $institution->id)
            ->where('shelf_number', $shelf->code)
            ->where('status', 'approved')
            ->paginate(20);

        return view('institution.public.shelf-show', compact('institution', 'shelf', 'books'));
    }

    /**
     * Search books in institution
     */
    public function search(Request $request, $institutionId)
    {
        $institution = Institution::findOrFail($institutionId);
        $query = $request->get('q');

        $books = Book::where('institution_id', $institutionId)
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('author', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->paginate(20);

        return view('institution.public.index', compact('institution', 'books'));
    }

    /**
     * Get book by ISBN
     */
    public function showByIsbn($institutionId, $isbn)
    {
        $institution = Institution::findOrFail($institutionId);
        $book = Book::where('isbn', $isbn)
            ->where('institution_id', $institutionId)
            ->firstOrFail();

        return $this->show($institutionId, $book->id);
    }

    /**
     * Get book by slug
     */
    public function showBySlug($institutionId, $slug)
    {
        return $this->show($institutionId, $slug);
    }

    /**
     * Get books by category
     */
    public function category($institutionId, $category)
    {
        $institution = Institution::findOrFail($institutionId);
        $books = Book::where('institution_id', $institutionId)
            ->where('category', $category)
            ->paginate(20);

        return view('institution.public.index', compact('institution', 'books', 'category'));
    }

    /**
     * Get featured books in institution
     */
    public function featured($institutionId)
    {
        $institution = Institution::findOrFail($institutionId);
        $books = Book::where('institution_id', $institutionId)
            ->where('is_featured', true)
            ->paginate(20);

        return view('institution.public.index', compact('institution', 'books'));
    }

    /**
     * Get trending books in institution
     */
    public function trending($institutionId)
    {
        $institution = Institution::findOrFail($institutionId);
        $books = Book::where('institution_id', $institutionId)
            ->where('is_trending', true)
            ->paginate(20);

        return view('institution.public.index', compact('institution', 'books'));
    }

    /**
     * Download book from institution
     */
    public function download($institutionId, $bookId)
    {
        $book = Book::where('id', $bookId)
            ->where('institution_id', $institutionId)
            ->firstOrFail();

        if (auth()->check() && (!$book->isPaidItem() || $book->userHasAccess(auth()->id()))) {
            $book->increment('downloads');

            if ($book->file_path && file_exists(storage_path('app/public/' . $book->file_path))) {
                return response()->download(storage_path('app/public/' . $book->file_path));
            }

            abort(404, 'File not found.');
        }

        abort(403, 'You do not have access to download this book.');
    }

    /**
     * Read book from institution
     */
    public function read($institutionId, $bookId)
    {
        $institution = Institution::findOrFail($institutionId);
        $book = Book::where('id', $bookId)
            ->where('institution_id', $institutionId)
            ->firstOrFail();

        $hasAccess = false;
        if (auth()->check()) {
            if (!$book->isPaidItem()) {
                $hasAccess = true;
            } else {
                $hasAccess = $book->userHasAccess(auth()->id());
            }
        }

        if (!$hasAccess) {
            abort(403, 'You do not have access to read this book.');
        }

        $progress = null;
        if (auth()->check()) {
            $progress = UserBook::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'book_id' => $book->id,
                ],
                [
                    'status' => 'reading',
                    'last_accessed_at' => now(),
                ]
            );
        }

        $book->increment('views_count');

        return view('institution.public.read', compact('institution', 'book', 'progress'));
    }

    /**
     * Update reading progress for institution book
     */
    public function updateProgress(Request $request, $institutionId, $bookId)
    {
        $book = Book::where('id', $bookId)
            ->where('institution_id', $institutionId)
            ->firstOrFail();

        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'progress_percent' => 'required|integer|min:0|max:100',
            'status' => 'nullable|string|in:reading,completed',
        ]);

        $userBook = UserBook::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'book_id' => $book->id,
            ],
            [
                'progress_percent' => $request->progress_percent,
                'status' => $request->status ?? 'reading',
                'last_accessed_at' => now(),
            ]
        );

        if ($request->status === 'completed') {
            $userBook->completed_at = now();
            $userBook->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Progress updated successfully',
            'progress' => $userBook,
        ]);
    }
}