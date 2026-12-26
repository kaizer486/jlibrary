<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookshopBook;
use App\Models\Shelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\CertificateController;
use App\Models\Certificate;
use App\Mail\CertificateEarnedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use App\Services\NewBookNotifier;

class BookController extends Controller
{
    private function getBookModel()
    {
        $institution = auth()->user()->institution;
        if ($institution && $institution->type === 'bookstore') {
            return new BookshopBook();
        }
        return new Book();
    }

    private function getBookModelClass()
    {
        $institution = auth()->user()->institution;
        if ($institution && $institution->type === 'bookstore') {
            return BookshopBook::class;
        }
        return Book::class;
    }

    public function index(Request $request)
{
    $institution = auth()->user()->institution;
    if (!$institution) abort(403, 'You do not belong to any institution.');

    $bookModel = $this->getBookModelClass();

    $query = $bookModel::where('institution_id', $institution->id);

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('author', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('book_code', 'LIKE', "%{$search}%");
        });
    }
    if ($request->filled('status')) $query->where('status', $request->status);
    if ($request->filled('shelf'))  $query->where('shelf_number', $request->shelf);

    // Fetch all matching rows, then group copies of the same title
   // Group copies by normalized title
$all = $query->orderByDesc('created_at')->orderBy('book_code')->get();

$normalize = fn ($s) => preg_replace('/\s+/u', ' ', strtolower(trim((string) $s)));

$grouped = $all->groupBy(fn ($b) => $normalize($b->title))
    ->map(function ($copies) {
        $first = $copies->first();   // copies are sorted by book_code → first is the lowest code
        $total = $copies->count();

        return [
            'representative' => $first,
            'copies'         => $copies->values(), // full list for the show page
            'total'          => $total,
            'title_code'     => $first->book_code, // ← the ONE shared number for the index
            'title'          => $first->title,
            'author'         => $first->author,
            'category'       => $first->category,
            'shelf_number'   => $first->shelf_number,
            'status'         => $copies->pluck('status')->contains('pending') ? 'pending'
                                : ($copies->pluck('status')->contains('approved') ? 'approved' : $first->status),
            'price'          => $first->price,
            'is_paid'        => $first->is_paid,
            'cover_image'    => $first->cover_image,
        ];
    })->values();

    // Manual pagination of the grouped collection
    $perPage = 15;
    $page    = max(1, (int) $request->get('page', 1));
    $slice   = $grouped->forPage($page, $perPage);

    $books = new \Illuminate\Pagination\LengthAwarePaginator(
        $slice,
        $grouped->count(),
        $perPage,
        $page,
        ['path' => $request->url(), 'query' => $request->query()]
    );

    $shelves = Shelf::where('institution_id', $institution->id)
        ->where('status', 'active')
        ->get();

    $stats = [
        'total'    => $bookModel::where('institution_id', $institution->id)->count(),
        'approved' => $bookModel::where('institution_id', $institution->id)->where('status', 'approved')->count(),
        'pending'  => $bookModel::where('institution_id', $institution->id)->where('status', 'pending')->count(),
        'rejected' => $bookModel::where('institution_id', $institution->id)->where('status', 'rejected')->count(),
    ];

    $isBookstore = $institution->type === 'bookstore';

    if ($isBookstore) {
        return view('institution.books.index-bookstore', compact('books', 'stats', 'institution'));
    }

    return view('institution.books.index', compact('books', 'shelves', 'stats', 'institution', 'isBookstore'));
}
    public function create()
    {
        $user = auth()->user();
        if (!$user) abort(403, 'You need to be logged in.');

        $institution = $user->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $shelves = Shelf::where('institution_id', $institution->id)
            ->where('status', 'active')
            ->get();

        $isBookstore = $institution->type === 'bookstore';

        return view('institution.books.create', [
            'institution' => $institution,
            'shelves' => $shelves,
            'isBookstore' => $isBookstore,
        ]);
    }

    /**
     * Store one or more copies in a single submit.
     * Each code in book_codes[] becomes its own Book record.
     */
    public function store(Request $request)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $isBookstore = $institution->type === 'bookstore';

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'nullable|string|max:255',
            'category'     => 'nullable|string|max:100',
            'description'  => 'nullable|string',
            'is_paid'      => 'boolean',
            'price'        => 'nullable|numeric|min:0',
            'status'       => 'required|in:pending,approved,rejected,active,inactive,out_of_stock',
            'shelf_number' => 'nullable|string|max:50',
            'shelf_name'   => 'nullable|string|max:100',
            'column_location' => 'nullable|string|max:100',
            'position'     => 'nullable|string|max:100',
            'floor'        => 'nullable|string|max:50',
            'section'      => 'nullable|string|max:100',
            'cover_image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file'         => 'nullable|file|mimes:pdf|max:10240',
            'total_pages'  => 'nullable|integer|min:1',
            'is_bookstore_item' => 'nullable|boolean',
            'book_type'    => 'nullable|in:softcopy,hardcopy,both',
            'softcopy_price'  => 'nullable|numeric|min:0',
            'hardcopy_price'  => 'nullable|numeric|min:0',
            'stock_quantity'  => 'nullable|integer|min:0',
            'hardcopy_available' => 'nullable|boolean',
            'published_date' => 'nullable|date',
            'quantity'       => 'nullable|integer|min:1|max:1000',
            'rights_confirmed' => ['accepted'],
            'subscription_price' => ['nullable', 'numeric', 'min:0'],
            'subscription_commission_percent' => [
                'nullable', 'numeric', 'min:0',
                'max:' . app(\App\Services\SubscriptionCommissionService::class)->maxUploaderPercent(),
            ],

            // Book codes repeater
            'book_codes'   => 'required|array|min:1',
            'book_codes.*' => ['required', 'string', 'max:30', 'distinct', 'regex:/^[A-Za-z0-9\-_\/]*$/'],
        ], [
            'book_codes.*.regex' => 'Book Number can only contain letters, numbers, dashes, underscores, and slashes.',
            'book_codes.*.max'   => 'Book Number cannot be longer than 30 characters.',
        ]);

        // Base data shared across all copies
        $baseData = [
            'institution_id' => $institution->id,
            'uploaded_by'    => auth()->id(),
            'title'          => $validated['title'],
            'author'         => $validated['author'] ?? null,
            'category'       => $validated['category'] ?? null,
            'description'    => $validated['description'] ?? null,
            'is_paid'        => $validated['is_paid'] ?? false,
            'price'          => $validated['price'] ?? 0,
            'status'         => $validated['status'] ?? 'pending',
            'shelf_number'   => $validated['shelf_number'] ?? null,
            'shelf_name'     => $validated['shelf_name'] ?? null,
            'column_location'=> $validated['column_location'] ?? null,
            'position'       => $validated['position'] ?? null,
            'floor'          => $validated['floor'] ?? null,
            'section'        => $validated['section'] ?? null,
            'total_pages'    => $validated['total_pages'] ?? 0,
            'is_bookstore_item' => $validated['is_bookstore_item'] ?? ($isBookstore ? true : false),
            'book_type'      => $validated['book_type'] ?? 'both',
            'softcopy_price' => $validated['softcopy_price'] ?? null,
            'hardcopy_price' => $validated['hardcopy_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'] ?? 0,
            'hardcopy_available' => (bool) ($validated['hardcopy_available'] ?? false),
            'published_date' => $validated['published_date'] ?? null,
            'quantity'       => 1,   // each record = ONE physical copy
            'rights_confirmed'    => true,
            'rights_confirmed_at' => now(),
            'subscription_price'  => $validated['subscription_price'] ?? 0,
            'subscription_commission_percent' => $validated['subscription_commission_percent'] ?? 0,
        ];

        // Store files once (shared across all copies)
        if ($request->hasFile('cover_image')) {
            $baseData['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }
        if ($request->hasFile('file')) {
            $baseData['file_path'] = $request->file('file')->store('books/pdfs', 'public');
        }

        // Normalize + duplicate-check all codes before creating anything
        $codes = $validated['book_codes'];
        $prepared = [];
        $duplicates = [];

        foreach ($codes as $raw) {
            $rawCode = trim($raw);

            if ($rawCode === '') {
                $finalCode = $this->generateBookCode($institution->id);
            } elseif (ctype_digit($rawCode)) {
                $finalCode = 'LIB-' . $institution->id . '-' . str_pad($rawCode, 4, '0', STR_PAD_LEFT);
            } else {
                $finalCode = $rawCode;
            }

            if ($this->bookCodeExists($finalCode, $institution->id)) {
                $duplicates[] = $finalCode;
            } else {
                $prepared[] = $finalCode;
            }
        }

        if (!empty($duplicates)) {
            throw ValidationException::withMessages([
                'book_codes' => 'These Book Numbers already exist: ' . implode(', ', $duplicates),
            ]);
        }

        // Create one record per code inside a transaction
        $bookModelClass = $this->getBookModelClass();
        $created = 0;

        DB::transaction(function () use ($prepared, $baseData, $bookModelClass, &$created) {
            foreach ($prepared as $code) {
                $row = $baseData;
                $row['book_code'] = $code;
                $bookModelClass::create($row);
                $created++;
            }
        });

        // Increment shelf count by number of copies created
        if (!empty($baseData['shelf_number'])) {
            $shelf = Shelf::where('code', $baseData['shelf_number'])
                ->where('institution_id', $institution->id)
                ->first();
            if ($shelf) {
                $shelf->increment('current_count', $created);
            }
        }

        // Notify readers if the book was approved
        if ($baseData['status'] === 'approved') {
            $firstBook = $bookModelClass::where('institution_id', $institution->id)
                ->whereIn('book_code', $prepared)
                ->first();
            if ($firstBook) {
                app(NewBookNotifier::class)->notify($firstBook);
            }
        }

        return redirect()->route('institution.books.index')
            ->with('success', $created > 1
                ? "{$created} book copies added successfully!"
                : 'Book created successfully!');
    }

    public function show($id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $bookModel = $this->getBookModelClass();

        $book = $bookModel::where('institution_id', $institution->id)->where('id', $id)->first();
        if (!$book) {
            $otherModel = $institution->type === 'bookstore' ? Book::class : BookshopBook::class;
            $book = $otherModel::where('institution_id', $institution->id)->where('id', $id)->first();
        }
        if (!$book) abort(404, 'Book not found in this institution.');

        $isBookstore = $institution->type === 'bookstore';

        $relatedBooks = $bookModel::where('institution_id', $institution->id)
            ->where('id', '!=', $book->id)
            ->where('category', $book->category)
            ->whereIn('status', ['approved', 'active'])
            ->limit(8)
            ->get();

        return view('institution.books.show', compact('book', 'institution', 'isBookstore', 'relatedBooks'));
    }

    public function edit($id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $bookModel = $this->getBookModelClass();
        $book = $bookModel::where('institution_id', $institution->id)->where('id', $id)->first();

        if (!$book) {
            $otherModel = $institution->type === 'bookstore' ? Book::class : BookshopBook::class;
            $book = $otherModel::where('institution_id', $institution->id)->where('id', $id)->first();
        }
        if (!$book) abort(404, 'Book not found in this institution.');

        $isBookstore = $institution->type === 'bookstore';

        $shelves = Shelf::where('institution_id', $institution->id)
            ->where('status', 'active')
            ->get();

        return view('institution.books.edit', compact('book', 'shelves', 'institution', 'isBookstore'));
    }

    public function update(Request $request, $id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $bookModel = $this->getBookModelClass();
        $book = $bookModel::where('institution_id', $institution->id)->findOrFail($id);

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'nullable|string|max:255',
            'category'     => 'nullable|string|max:100',
            'description'  => 'nullable|string',
            'is_paid'      => 'boolean',
            'price'        => 'nullable|numeric|min:0',
            'status'       => 'required|in:pending,approved,rejected,active,inactive,out_of_stock',
            'shelf_number' => 'nullable|string|max:50',
            'shelf_name'   => 'nullable|string|max:100',
            'column_location' => 'nullable|string|max:100',
            'position'     => 'nullable|string|max:100',
            'floor'        => 'nullable|string|max:50',
            'section'      => 'nullable|string|max:100',
            'cover_image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file'         => 'nullable|file|mimes:pdf|max:10240',
            'total_pages'  => 'nullable|integer|min:1',
            'is_bookstore_item' => 'nullable|boolean',
            'book_type'    => 'nullable|in:softcopy,hardcopy,both',
            'softcopy_price'  => 'nullable|numeric|min:0',
            'hardcopy_price'  => 'nullable|numeric|min:0',
            'stock_quantity'  => 'nullable|integer|min:0',
            'book_code'    => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-_\/]*$/'],
            'published_date' => 'nullable|date',
            'quantity'     => 'nullable|integer|min:1',
            'rights_confirmed' => ['nullable', 'boolean'],
        ], [
            'book_code.regex' => 'Book Number can only contain letters, numbers, dashes, underscores, and slashes.',
            'book_code.max'   => 'Book Number cannot be longer than 30 characters.',
        ]);

        $data = [
            'title'        => $validated['title'],
            'author'       => $validated['author'] ?? null,
            'category'     => $validated['category'] ?? null,
            'description'  => $validated['description'] ?? null,
            'is_paid'      => $validated['is_paid'] ?? false,
            'price'        => $validated['price'] ?? 0,
            'status'       => $validated['status'],
            'shelf_number' => $validated['shelf_number'] ?? null,
            'shelf_name'   => $validated['shelf_name'] ?? null,
            'column_location' => $validated['column_location'] ?? null,
            'position'     => $validated['position'] ?? null,
            'floor'        => $validated['floor'] ?? null,
            'section'      => $validated['section'] ?? null,
            'total_pages'  => $validated['total_pages'] ?? 0,
            'is_bookstore_item' => $validated['is_bookstore_item'] ?? false,
            'book_type'    => $validated['book_type'] ?? 'both',
            'softcopy_price' => $validated['softcopy_price'] ?? null,
            'hardcopy_price' => $validated['hardcopy_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'] ?? 0,
            'published_date' => $validated['published_date'] ?? null,
            'quantity'     => $validated['quantity'] ?? 1,
            'rights_confirmed'    => true,
            'rights_confirmed_at' => now(),
        ];

        if ($institution->type !== 'bookstore') {
            $rawCode = trim($validated['book_code'] ?? '');

            if ($rawCode === '') {
                $data['book_code'] = $book->book_code ?? $this->generateBookCode($institution->id);
            } elseif (ctype_digit($rawCode)) {
                $data['book_code'] = 'LIB-' . $institution->id . '-' . str_pad($rawCode, 4, '0', STR_PAD_LEFT);
            } else {
                $data['book_code'] = $rawCode;
            }

            if ($this->bookCodeExists($data['book_code'], $institution->id, $book->id)) {
                throw ValidationException::withMessages([
                    'book_code' => "The Book Number '{$data['book_code']}' is already in use at this institution. Please choose a different number.",
                ]);
            }
        }

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }
        if ($request->hasFile('file')) {
            if ($book->file_path) Storage::disk('public')->delete($book->file_path);
            $data['file_path'] = $request->file('file')->store('books/pdfs', 'public');
        }

        $book->update($data);

        if ($book->shelf_number) {
            $shelf = Shelf::where('code', $book->shelf_number)
                ->where('institution_id', $institution->id)
                ->first();
            if ($shelf) $shelf->increment('current_count');
        }

        return redirect()->route('institution.books.index')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $bookModel = $this->getBookModelClass();
        $book = $bookModel::where('institution_id', $institution->id)->findOrFail($id);

        if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
        if ($book->file_path)   Storage::disk('public')->delete($book->file_path);

        if ($book->shelf_number) {
            $shelf = Shelf::where('code', $book->shelf_number)
                ->where('institution_id', $institution->id)
                ->first();
            if ($shelf) $shelf->decrement('current_count');
        }

        $book->delete();

        return redirect()->route('institution.books.index')
            ->with('success', 'Book deleted successfully!');
    }

    public function approve($id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $bookModel = $this->getBookModelClass();
        $book = $bookModel::where('institution_id', $institution->id)->findOrFail($id);

        $book->update(['status' => 'approved']);
        app(NewBookNotifier::class)->notify($book);

        return redirect()->route('institution.books.index')
            ->with('success', 'Book approved successfully!');
    }

    public function toggleStock($id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $bookModel = $this->getBookModelClass();
        $book = $bookModel::where('institution_id', $institution->id)->findOrFail($id);

        $newStatus = $book->status === 'active' ? 'inactive' : 'active';
        $book->update(['status' => $newStatus]);

        return redirect()->route('institution.books.index')
            ->with('success', 'Book stock status updated successfully!');
    }

    public function updateProgress(Request $request, $bookId)
    {
        $book = Book::where('institution_id', auth()->user()->institution_id)->findOrFail($bookId);

        $request->validate([
            'progress'         => 'nullable|integer|min:0|max:100',
            'progress_percent' => 'nullable|integer|min:0|max:100',
            'current_page'     => 'nullable|integer|min:1',
            'status'           => 'nullable|in:want_to_read,reading,completed',
        ]);

        $progress = $request->input('progress_percent', $request->input('progress', 0));
        $currentPage = $request->input(
            'current_page',
            max(1, (int) round(($progress / 100) * ($book->total_pages ?: 100)))
        );

        $user = auth()->user();
        $user->books()->syncWithoutDetaching([
            $book->id => [
                'progress_percent' => $progress,
                'current_page'     => $currentPage,
                'status'           => $progress >= 100 ? 'completed' : 'reading',
                'updated_at'       => now(),
            ]
        ]);

        if ($progress >= 100) {
            $existing = Certificate::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->first();

            if (!$existing) {
                $certificateController = new CertificateController();
                $certificate = $certificateController->generateFromBook($book, 100);

                try {
                    Mail::to($user->email)->send(new CertificateEarnedMail(
                        $user->full_name,
                        $book->title,
                        100,
                        70
                    ));
                } catch (\Exception $e) {
                    \Log::error('Failed to send certificate email: ' . $e->getMessage());
                }

                return response()->json([
                    'success' => true,
                    'message' => '🎉 Congratulations! You earned a certificate for completing this book!',
                    'certificate_earned' => true,
                    'certificate_id' => $certificate->id,
                    'redirect' => route('certificates.show', $certificate)
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Progress updated successfully',
            'progress' => $progress,
            'current_page' => $currentPage,
        ]);
    }

    public function bulkAction(Request $request)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $request->validate([
            'ids'    => 'required|array',
            'ids.*'  => 'exists:books,id',
            'action' => 'required|in:delete,approve,reject',
        ]);

        $bookModel = $this->getBookModelClass();
        $books = $bookModel::whereIn('id', $request->ids)
            ->where('institution_id', $institution->id)
            ->get();

        foreach ($books as $book) {
            if ($request->action === 'delete') {
                if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
                if ($book->file_path)   Storage::disk('public')->delete($book->file_path);
                $book->delete();
            } else {
                $book->update(['status' => $request->action]);
                if ($request->action === 'approve') {
                    app(NewBookNotifier::class)->notify($book->fresh());
                }
            }
        }

        $message = $request->action === 'delete'
            ? 'Selected books deleted successfully!'
            : 'Selected books ' . $request->action . 'ed successfully!';

        return redirect()->route('institution.books.index')->with('success', $message);
    }

    /**
     * Generate a unique book code for the institution (auto-increments).
     */
    private function generateBookCode(int $institutionId): string
    {
        $prefix = 'LIB-' . $institutionId . '-';

        $existing = Book::withTrashed()
            ->where('institution_id', $institutionId)
            ->where('book_code', 'LIKE', $prefix . '%')
            ->pluck('book_code')
            ->map(fn ($code) => (int) str_replace($prefix, '', $code))
            ->max() ?? 0;

        $next = $existing + 1;

        while ($this->bookCodeExists($prefix . str_pad($next, 4, '0', STR_PAD_LEFT), $institutionId)) {
            $next++;
        }

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check if a book code exists in the books table (and optionally bookshop_books).
     */
    private function bookCodeExists(string $code, int $institutionId, ?int $excludeId = null): bool
    {
        $bookQuery = Book::withTrashed()
            ->where('institution_id', $institutionId)
            ->where('book_code', $code);

        if ($excludeId) $bookQuery->where('id', '!=', $excludeId);
        if ($bookQuery->exists()) return true;

        if (\Illuminate\Support\Facades\Schema::hasColumn('bookshop_books', 'book_code')) {
            $bookshopQuery = BookshopBook::where('institution_id', $institutionId)
                ->where('book_code', $code);

            if ($excludeId) $bookshopQuery->where('id', '!=', $excludeId);
            if ($bookshopQuery->exists()) return true;
        }

        return false;
    }
}