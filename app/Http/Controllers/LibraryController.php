<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MyOrdersExport;
use Illuminate\Support\Str;
use App\Models\Book;
use App\Models\BookshopBook;
use App\Models\UserBook;
use App\Models\Payment;
use App\Models\Institution;
use App\Models\DownloadLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class LibraryController extends Controller
{
    const DAILY_DOWNLOAD_LIMIT = 5;

    protected function getCategories()
    {
        return [
            'Computer Science & Information Technology',
            'Artificial Intelligence & Data Science',
            'Engineering & Technology',
            'Mathematics & Statistics',
            'Physical Sciences',
            'Biological Sciences',
            'Health & Medical Sciences',
            'Public Health',
            'Agriculture & Veterinary Sciences',
            'Environmental & Earth Sciences',
            'Business & Management',
            'Economics & Finance',
            'Accounting',
            'Marketing',
            'Entrepreneurship',
            'Law',
            'Education',
            'Social Sciences',
            'Psychology',
            'Political Science & Public Administration',
            'Humanities',
            'Philosophy',
            'Languages & Linguistics',
            'Literature',
            'History & Archaeology',
            'Geography & Tourism',
            'Religion & Theology',
            'Arts, Design & Music',
            'Architecture & Urban Planning',
            'Children\'s Books',
            'Fiction',
            'Non-Fiction',
            'Biographies & Memoirs',
            'Self-Help & Personal Development',
            'Leadership',
            'Research & Academic Publications',
            'Journals & Conference Proceedings',
            'Theses & Dissertations',
            'Government Publications',
            'Policies, Acts & Regulations',
            'Reports & White Papers',
            'Reference Books',
            'Open Educational Resources (OER)',
            'Newspapers & Magazines',
            'Encyclopedias & Dictionaries',
        ];
    }

    /**
     * Display all books in the global library with filters.
     * INSTITUTION BOOKS ARE EXCLUDED — they only appear inside their own institution.
     */
    public function index(Request $request)
    {
        if ($request->get('view') === 'articles') {
            return redirect()->route('articles.index');
        }

        // Get GLOBAL books only — institution_id must be NULL
        $regularBooks = Book::where('status', 'approved')
            ->whereNull('institution_id')
            ->get();

        // Bookstore books are always global (they have no institution ownership concept)
        $bookstoreBooks = BookshopBook::where('status', 'active')->get();

        $allBooks = $regularBooks->merge($bookstoreBooks);

        // ==========================================
        // FILTERS
        // ==========================================

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $allBooks = $allBooks->filter(function ($book) use ($search) {
                return stripos($book->title, $search) !== false ||
                       stripos($book->author ?? '', $search) !== false ||
                       stripos($book->description ?? '', $search) !== false;
            });
        }

        if ($request->has('category') && $request->category) {
            $allBooks = $allBooks->filter(function ($book) use ($request) {
                return $book->category == $request->category;
            });
        }

        if ($request->has('sub_category') && $request->sub_category) {
            $allBooks = $allBooks->filter(function ($book) use ($request) {
                return $book->sub_category == $request->sub_category;
            });
        }

        if ($request->has('trending') && $request->trending == 'true') {
            $allBooks = $allBooks->filter(function ($book) {
                return $book->is_trending == true;
            });
        }

        if ($request->has('recent') && $request->recent == 'true') {
            $allBooks = $allBooks->sortByDesc('created_at');
        }

        if ($request->has('featured') && $request->featured == 'true') {
            $allBooks = $allBooks->filter(function ($book) {
                return $book->is_featured == true;
            });
        }

        if ($request->has('price_type') && $request->price_type) {
            if ($request->price_type == 'free') {
                $allBooks = $allBooks->filter(function ($book) {
                    return $book->is_paid == false || $book->is_paid == 0;
                });
            } elseif ($request->price_type == 'paid') {
                $allBooks = $allBooks->filter(function ($book) {
                    return $book->is_paid == true || $book->is_paid == 1;
                });
            }
        }

        if ($request->get('format') === 'hardcopy') {
            $allBooks = $allBooks->filter(function ($book) {
                if (method_exists($book, 'offersHardcopy')) {
                    return $book->offersHardcopy();
                }
                return !empty($book->hardcopy_available)
                    && (float) ($book->hardcopy_price ?? 0) > 0;
            })->values();
        }

        // Institution filter — but since we already excluded institution books,
        // this filter only makes sense if the user explicitly wants a specific institution's books.
        // In that case we redirect them to the institution page instead.
        if ($request->has('institution_id') && $request->institution_id) {
            return redirect()->route('institution.public.index', $request->institution_id);
        }

        if ($request->has('author') && $request->author) {
            $author = $request->author;
            $allBooks = $allBooks->filter(function ($book) use ($author) {
                return stripos($book->author ?? '', $author) !== false;
            });
        }

        // ==========================================
        // SORTING
        // ==========================================
        $sort = $request->get('sort', 'latest');

        switch ($sort) {
            case 'latest':       $allBooks = $allBooks->sortByDesc('created_at'); break;
            case 'oldest':       $allBooks = $allBooks->sortBy('created_at'); break;
            case 'title_asc':    $allBooks = $allBooks->sortBy('title'); break;
            case 'title_desc':   $allBooks = $allBooks->sortByDesc('title'); break;
            case 'downloads':    $allBooks = $allBooks->sortByDesc('downloads'); break;
            case 'views':        $allBooks = $allBooks->sortByDesc('views_count'); break;
            case 'price_low':    $allBooks = $allBooks->sortBy('price'); break;
            case 'price_high':   $allBooks = $allBooks->sortByDesc('price'); break;
            default:             $allBooks = $allBooks->sortByDesc('created_at');
        }

        // ==========================================
        // PAGINATION
        // ==========================================
        $perPage = $request->get('per_page', 84);
        $page = $request->get('page', 1);

        $books = new LengthAwarePaginator(
            $allBooks->forPage($page, $perPage),
            $allBooks->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $categories = $this->getCategories();
        $institutions = Institution::where('status', 'approved')->get();

        return view('library.index', compact('books', 'categories', 'institutions'));
    }

    public function exportExcel(Request $request)
    {
        $filename = 'my-orders-' . now()->format('Y-m-d-His') . '.xlsx';
        return Excel::download(new MyOrdersExport(), $filename);
    }

    /**
     * Show a single book.
     * Institution books are redirected to their institution page.
     */
    public function show($id)
    {
        $book = Book::find($id);
        if (!$book) {
            $book = BookshopBook::find($id);
        }

        if (!$book) {
            abort(404, 'Book not found.');
        }

        // Institution book → redirect to its institution page
        if (!empty($book->institution_id)) {
            return redirect()->route('institution.public.show', [
                'institutionId' => $book->institution_id,
                'book' => $book->id,
            ]);
        }

        if (isset($book->views_count)) {
            $book->increment('views_count');
        }

        $book->load(['uploader', 'ratings.user', 'reviews.user']);
        $book->loadCount(['ratings', 'reviews', 'bookmarks']);

        $hasAccess = false;
        $progress = null;

        if (auth()->check()) {
            $hasAccess = !$book->isPaidItem() || $book->userHasAccess(auth()->id());
            $progress = auth()->user()->books()->where('book_id', $book->id)->first();
        }

        return view('library.global-book-show', compact('book', 'hasAccess', 'progress'));
    }

    /**
     * Read book online. Institution books redirect to institution reader.
     */
    public function read($bookId)
{
    $user = auth()->user();

    $book = Book::find($bookId);
    if (!$book) {
        $book = BookshopBook::find($bookId);
    }

    if (!$book) {
        abort(404, 'Book not found.');
    }

    // Institution book → redirect to institution reader
    if (!empty($book->institution_id)) {
        return redirect()->route('institution.public.read', [
            'institutionId' => $book->institution_id,
            'book' => $book->id,
        ]);
    }

    // ---- DRM PIN gate for paid books ----
  if ($book->isPaidItem()) {
    if (!$user || !$book->userHasAccess($user->id)) {
        return redirect()->route('library.show', $book->id)
            ->with('error', 'You need to purchase this book to read it.');
    }

    $pinVerified = (bool) session("pin_verified.{$book->id}", false);
    if (!$pinVerified) {
        return redirect()->route('library.pin', $book->id);
    }

    $access = \App\Models\BookAccess::where('user_id', $user->id)
        ->where('book_id', $book->id)
        ->first();

    if ($access && $access->isExpired()) {
        session()->forget("pin_verified.{$book->id}");
        return redirect()->route('library.show', $book->id)
            ->with('error', 'Your access to this book has expired.');
    }

    // Phase 3: active-device enforcement
    if ($access && $access->current_device_token) {
        $token = app(\App\Services\DeviceTrackerService::class)->peekToken(request());
        if ($token && $token !== $access->current_device_token) {
            session()->forget("pin_verified.{$book->id}");
            return redirect()->route('library.pin', $book->id)
                ->with('error', 'Your session moved to another device. Please enter your PIN again.');
        }
    }
}
    // ---- Free book path (unchanged) ----
    if (!$book->isPaidItem()) {
        $userBook = $user->books()->where('book_id', $book->id)->first();

        if (!$userBook) {
            $user->books()->attach($book->id, [
                'status' => 'reading',
                'progress_percent' => 0,
                'current_page' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $currentPage = 0;
        } else {
            $currentPage = $userBook->pivot->current_page ?? 0;
        }

        return view('library.reader', compact('book', 'currentPage'));
    }

    // ---- Paid book, PIN verified ----
    $userBook = $user->books()->where('book_id', $book->id)->first();

    if (!$userBook) {
        $user->books()->attach($book->id, [
            'status' => 'reading',
            'progress_percent' => 0,
            'current_page' => 0,
            'purchased_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $currentPage = 0;
    } else {
        $currentPage = $userBook->pivot->current_page ?? 0;
    }

    return view('library.reader', compact('book', 'currentPage'));
}

    public function updateProgress(Request $request, $bookId)
    {
        $request->validate([
            'page' => 'required|integer|min:1',
            'total_pages' => 'required|integer'
        ]);

        $book = Book::find($bookId);
        if (!$book) {
            $book = BookshopBook::find($bookId);
        }

        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Book not found'], 404);
        }

        $progressPercent = round(($request->page / $request->total_pages) * 100);

        $userBook = UserBook::updateOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $book->id],
            [
                'current_page' => $request->page,
                'progress_percent' => $progressPercent,
                'status' => $progressPercent >= 100 ? 'completed' : 'reading'
            ]
        );

        return response()->json([
            'success' => true,
            'progress' => $progressPercent,
            'status' => $userBook->status
        ]);
    }

    public function myLibrary()
{
    $userId = Auth::id();

    $reading = \App\Models\UserBook::where('user_id', $userId)
        ->where('status', 'reading')
        ->with('book')->get();

    $completed = \App\Models\UserBook::where('user_id', $userId)
        ->where('status', 'completed')
        ->with('book')->get();

    $wantToRead = \App\Models\UserBook::where('user_id', $userId)
        ->where('status', 'want_to_read')
        ->with('book')->get();

    $purchased = Book::whereNull('institution_id')
        ->whereHas('payments', function ($q) use ($userId) {
            $q->where('user_id', $userId)->where('status', 'completed');
        })
        ->get();

    // Subscription-based access — active + expired
    $subscriptionsActive = \App\Models\BookAccess::where('user_id', $userId)
        ->where('type', 'subscription')
        ->where('expires_at', '>', now())
        ->with('book')
        ->orderBy('expires_at')
        ->get();

    $subscriptionsExpired = \App\Models\BookAccess::where('user_id', $userId)
        ->where('type', 'subscription')
        ->where('expires_at', '<=', now())
        ->with('book')
        ->orderByDesc('expires_at')
        ->get();

    return view('library.my-library', compact(
        'reading', 'completed', 'wantToRead', 'purchased',
        'subscriptionsActive', 'subscriptionsExpired'
    ));
}
    public function servePdf($bookId)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Please login to read this book.');
        }

        $book = Book::find($bookId);
        if (!$book) {
            $book = BookshopBook::find($bookId);
        }

        if (!$book) {
            abort(404, 'Book not found.');
        }

        // Institution books: redirect to institution reader
        if (!empty($book->institution_id)) {
            return redirect()->route('institution.public.read', [
                'institutionId' => $book->institution_id,
                'book' => $book->id,
            ]);
        }
        // ---- DRM: paid books are not served as raw PDF ----
if ($book->isPaidItem()) {
    abort(403, 'This book is online reading only.');
}

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return $this->returnPdfFile($book);
        }

        if (!$book->isPaidItem()) {
            return $this->returnPdfFile($book);
        }

        if (method_exists($book, 'userHasAccess') && $book->userHasAccess($user->id)) {
            return $this->returnPdfFile($book);
        }

        abort(403, 'You do not have permission to read this book.');
    }

    private function returnPdfFile($book)
    {
        $filePath = storage_path('app/public/' . $book->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'Book file not found.');
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $book->title . '.pdf"',
        ]);
    }

    public function addToLibrary(Request $request, $bookId)
    {
        $status = $request->status ?? 'want_to_read';

        $book = Book::find($bookId);
        if (!$book) {
            $book = BookshopBook::find($bookId);
        }

        if (!$book) {
            return redirect()->back()->with('error', 'Book not found.');
        }

        // Institution books shouldn't be added through the global library UI
        if (!empty($book->institution_id)) {
            return redirect()->route('institution.public.show', [
                'institutionId' => $book->institution_id,
                'book' => $book->id,
            ])->with('error', 'Please use the institution library to manage this book.');
        }

        UserBook::updateOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $book->id],
            ['status' => $status]
        );

        return redirect()->back()->with('success', 'Book added to your library!');
    }

    /**
     * Trending books — GLOBAL ONLY.
     */
    public function getTrendingBooks()
    {
        $books = Book::where('is_trending', true)
            ->where('status', 'approved')
            ->whereNull('institution_id')   // ← global only
            ->limit(10)
            ->get();

        return response()->json($books);
    }

    /**
     * Recent books — GLOBAL ONLY.
     */
    public function getRecentBooks()
    {
        $books = Book::where('status', 'approved')
            ->whereNull('institution_id')   // ← global only
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json($books);
    }

    /**
     * Featured books — GLOBAL ONLY.
     */
    public function getFeaturedBooks()
    {
        $books = Book::where('is_featured', true)
            ->where('status', 'approved')
            ->whereNull('institution_id')   // ← global only
            ->limit(10)
            ->get();

        return response()->json($books);
    }

    private function resolveBook($bookId)
    {
        $book = Book::find($bookId);
        if (!$book) {
            $book = BookshopBook::find($bookId);
            if ($book) {
                $book->is_paid = ($book->price > 0) ? 1 : 0;
            }
        }
        return $book;
    }

    private function todaysDownloadCount($userId): int
    {
        return DownloadLog::where('user_id', $userId)
            ->whereDate('downloaded_at', today())
            ->count();
    }

    public function download($bookId)
    {
        $user = auth()->user();

        if (!$user) {
            if (request()->ajax()) {
                return response()->json(['error' => 'Please log in to download books.'], 401);
            }
            return redirect()->back()->with('error', 'Please login to download books.');
        }

        $book = $this->resolveBook($bookId);
        if (!$book) {
            if (request()->ajax()) {
                return response()->json(['error' => 'Book not found.'], 404);
            }
            abort(404, 'Book not found.');
        }

        // Institution books: redirect to institution download
        if (!empty($book->institution_id)) {
            if (request()->ajax()) {
                return response()->json([
                    'error' => 'This book belongs to an institution. Please download it from the institution library.',
                    'redirect' => route('institution.public.show', [
                        'institutionId' => $book->institution_id,
                        'book' => $book->id,
                    ]),
                ], 302);
            }
            return redirect()->route('institution.public.show', [
                'institutionId' => $book->institution_id,
                'book' => $book->id,
            ]);
        }

        // ---- DRM: paid books cannot be downloaded ----
if ($book->isPaidItem()) {
    $msg = 'This book is online reading only. Downloading is not allowed.';

    if (request()->ajax()) {
        return response()->json(['error' => $msg], 403);
    }

    return redirect()->route('library.read', $book->id)->with('error', $msg);
}

        $todayCount = $this->todaysDownloadCount($user->id);

        if ($todayCount >= self::DAILY_DOWNLOAD_LIMIT) {
            if (request()->ajax()) {
                return response()->json([
                    'error' => 'You have reached the daily download limit of ' . self::DAILY_DOWNLOAD_LIMIT . ' books. Please try again tomorrow.',
                    'limit_reached' => true,
                    'remaining' => 0,
                    'used' => self::DAILY_DOWNLOAD_LIMIT
                ], 429);
            }
            return redirect()->back()->with('error', 'You have reached the daily download limit.');
        }

        if ($book->isPaidItem() && method_exists($book, 'userHasAccess') && !$book->userHasAccess($user->id)) {
            $message = 'Please purchase this book to download it.';
            if (request()->ajax()) {
                return response()->json(['error' => $message], 403);
            }
            return redirect()->route('library.show', $book->id)->with('error', $message);
        }

        $filePath = storage_path('app/public/' . $book->file_path);
        if (!file_exists($filePath)) {
            if (request()->ajax()) {
                return response()->json(['error' => 'The book file is currently unavailable.'], 404);
            }
            abort(404, 'Book file not found.');
        }

        try {
            DownloadLog::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'downloaded_at' => now(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to log download: ' . $e->getMessage());
        }

        if (isset($book->downloads)) {
            $book->increment('downloads');
        }

        $newCount = $this->todaysDownloadCount($user->id);
        $remaining = max(0, self::DAILY_DOWNLOAD_LIMIT - $newCount);
        $used = $newCount;

        if (request()->ajax()) {
            $message = 'Book downloaded successfully.';
            if ($remaining <= 1 && $remaining > 0) {
                $message = 'Book downloaded. You have ' . $remaining . ' download(s) remaining today.';
            }
            return response()->json([
                'success' => true,
                'message' => $message,
                'download_url' => route('library.download.raw', $book->id),
                'remaining' => $remaining,
                'used' => $used,
                'limit' => self::DAILY_DOWNLOAD_LIMIT,
                'book_title' => $book->title
            ]);
        }

        session()->flash('download_limit_remaining', $remaining);
        session()->flash('download_limit_used', $used);
        session()->flash('download_message', 'Book downloaded successfully. You have ' . $remaining . ' download(s) remaining today.');

        return response()->download($filePath, $book->title . '.pdf');
    }

    /**
 * Stream a PDF for PDF.js consumption.
 * Paid books: auth + PIN + active-device checks.
 * Free books: auth only.
 * Supports HTTP Range requests so PDF.js can page-load efficiently.
 */
public function stream($bookId)
{
    $user = auth()->user();

    $book = Book::find($bookId);
    if (!$book) $book = BookshopBook::find($bookId);

    if (!$book) abort(404, 'Book not found.');

    // Institution book → redirect to institution reader (not handled here)
    if (!empty($book->institution_id)) {
        abort(403, 'Use the institution reader.');
    }

    // Paid books → enforce PIN + active device
    if ($book->isPaidItem()) {
        if (!$user || !$book->userHasAccess($user->id)) {
            abort(403, 'Purchase required.');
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

    // Resolve file path (storage first, then public/media)
    $path = storage_path('app/public/' . $book->file_path);
    if (!is_file($path)) {
        $path = public_path('media/' . $book->file_path);
    }
    if (!is_file($path)) {
        abort(404, 'Book file not found.');
    }

    // Stream with Range support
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
    public function downloadRaw($bookId)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Please login to download books.');
        }

        $book = $this->resolveBook($bookId);
        if (!$book) {
            abort(404, 'Book not found.');
        }

        // Institution books: redirect
        if (!empty($book->institution_id)) {
            return redirect()->route('institution.public.show', [
                'institutionId' => $book->institution_id,
                'book' => $book->id,
            ]);
        }
        // ---- DRM: paid books cannot be downloaded ----
if ($book->isPaidItem()) {
    abort(403, 'This book is online reading only.');
}

        if ($this->todaysDownloadCount($user->id) >= self::DAILY_DOWNLOAD_LIMIT
            && !session()->has('download_limit_remaining')) {
            abort(429, 'Daily download limit reached.');
        }

        if ($book->isPaidItem() && method_exists($book, 'userHasAccess') && !$book->userHasAccess($user->id)) {
            abort(403, 'Please purchase this book to download it.');
        }

        $filePath = storage_path('app/public/' . $book->file_path);
        if (!file_exists($filePath)) {
            abort(404, 'Book file not found.');
        }

        return response()->download($filePath, $book->title . '.pdf');
    }
}