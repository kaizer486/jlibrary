<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Shelf;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use App\Helpers\LibraryNotificationHelper;
use App\Services\NewBookNotifier;

class BookController extends Controller
{
    /**
     * Display a listing of books — GROUPED by title.
     * Each logical book = one row with copy count + 1/N … N/N labels.
     */
    public function index(Request $request)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $query = Book::where('institution_id', $institution->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('author', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        if ($request->filled('status'))   $query->where('status', $request->status);
        if ($request->filled('shelf'))    $query->where('shelf_number', $request->shelf);
        if ($request->filled('category') && Schema::hasColumn('books', 'category')) {
            $query->where('category', $request->category);
        }

        // ─── Group copies by normalized title ───
       // Group copies by normalized title
$all = $query->orderBy('title')->orderBy('book_code')->get();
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

        $categories = collect();
        if (Schema::hasColumn('books', 'category')) {
            $categories = Book::where('institution_id', $institution->id)
                ->whereNotNull('category')
                ->select('category')
                ->distinct()
                ->pluck('category');
        }

        $stats = [
            'total'    => Book::where('institution_id', $institution->id)->count(),
            'approved' => Book::where('institution_id', $institution->id)->where('status', 'approved')->count(),
            'pending'  => Book::where('institution_id', $institution->id)->where('status', 'pending')->count(),
            'rejected' => Book::where('institution_id', $institution->id)->where('status', 'rejected')->count(),
        ];

        return view('librarian.books.index', compact('books', 'institution', 'shelves', 'categories', 'stats'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create()
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $shelves = Shelf::where('institution_id', $institution->id)
            ->where('status', 'active')
            ->get();

        return view('librarian.books.create', compact('institution', 'shelves'));
    }

    /**
     * Store a newly created book.
     */
    public function store(Request $request)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403, 'You do not belong to any institution.');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_paid' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected',
            'shelf_number' => 'nullable|string|max:50|exists:shelves,code',
            'shelf_name' => 'nullable|string|max:100',
            'column_location' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'floor' => 'nullable|string|max:50',
            'section' => 'nullable|string|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'total_pages' => 'nullable|integer|min:1',
            'rights_confirmed' => ['accepted'],
        ]);

        $data = [
            'institution_id' => $institution->id,
            'uploaded_by' => auth()->id(),
            'rights_confirmed'    => true,
            'rights_confirmed_at' => now(),
            'title' => $validated['title'],
            'author' => $validated['author'] ?? null,
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_paid' => $validated['is_paid'] ?? false,
            'price' => $validated['price'] ?? 0,
            'status' => $validated['status'] ?? 'pending',
            'shelf_number' => $validated['shelf_number'] ?? null,
            'shelf_name' => $validated['shelf_name'] ?? null,
            'column_location' => $validated['column_location'] ?? null,
            'position' => $validated['position'] ?? null,
            'floor' => $validated['floor'] ?? null,
            'section' => $validated['section'] ?? null,
            'total_pages' => $validated['total_pages'] ?? 0,
        ];

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('books/pdfs', 'public');
        }

        $book = Book::create($data);

        if ($book->shelf_number) {
            $shelf = Shelf::where('code', $book->shelf_number)
                ->where('institution_id', $institution->id)
                ->first();
            if ($shelf) $shelf->increment('current_count');
        }

        LibraryNotificationHelper::bookAdded($institution->id, $book, auth()->user());

        if ($book->status === 'approved') {
            app(NewBookNotifier::class)->notify($book);
        }

        return redirect()->route('librarian.books.index')
            ->with('success', 'Book created successfully!');
    }

    /**
     * Display the specified book (with its copies).
     */
    public function show(Book $book)
    {
        $institution = auth()->user()->institution;

        if ($book->institution_id !== $institution->id) {
            abort(403, 'This book does not belong to your institution.');
        }

        // All copies of the same title (normalized)
        $normalize = fn ($s) => preg_replace('/\s+/u', ' ', strtolower(trim((string) $s)));
        $titleKey = $normalize($book->title);

        $copies = Book::where('institution_id', $institution->id)
            ->get()
            ->filter(fn ($b) => $normalize($b->title) === $titleKey)
            ->sortBy('book_code')
            ->values();

        return view('librarian.books.show', compact('book', 'institution', 'copies'));
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book)
    {
        $institution = auth()->user()->institution;

        if ($book->institution_id !== $institution->id) {
            abort(403, 'This book does not belong to your institution.');
        }

        $shelves = Shelf::where('institution_id', $institution->id)
            ->where('status', 'active')
            ->get();

        return view('librarian.books.edit', compact('book', 'institution', 'shelves'));
    }

    /**
     * Update the specified book.
     */
    public function update(Request $request, Book $book)
    {
        $institution = auth()->user()->institution;

        if ($book->institution_id !== $institution->id) {
            abort(403, 'This book does not belong to your institution.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_paid' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected',
            'shelf_number' => 'nullable|string|max:50|exists:shelves,code',
            'shelf_name' => 'nullable|string|max:100',
            'column_location' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'floor' => 'nullable|string|max:50',
            'section' => 'nullable|string|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'total_pages' => 'nullable|integer|min:1',
            'rights_confirmed' => ['nullable', 'boolean'],
        ]);

        $data = [
            'title' => $validated['title'],
            'author' => $validated['author'] ?? null,
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_paid' => $validated['is_paid'] ?? false,
            'price' => $validated['price'] ?? 0,
            'status' => $validated['status'] ?? 'pending',
            'shelf_number' => $validated['shelf_number'] ?? null,
            'shelf_name' => $validated['shelf_name'] ?? null,
            'column_location' => $validated['column_location'] ?? null,
            'position' => $validated['position'] ?? null,
            'floor' => $validated['floor'] ?? null,
            'section' => $validated['section'] ?? null,
            'total_pages' => $validated['total_pages'] ?? 0,
        ];

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }
        if ($request->hasFile('file')) {
            if ($book->file_path) Storage::disk('public')->delete($book->file_path);
            $data['file_path'] = $request->file('file')->store('books/pdfs', 'public');
        }

        if ($book->shelf_number !== ($validated['shelf_number'] ?? null)) {
            if ($book->shelf_number) {
                $oldShelf = Shelf::where('code', $book->shelf_number)
                    ->where('institution_id', $institution->id)->first();
                if ($oldShelf) $oldShelf->decrement('current_count');
            }
            if ($validated['shelf_number'] ?? null) {
                $newShelf = Shelf::where('code', $validated['shelf_number'])
                    ->where('institution_id', $institution->id)->first();
                if ($newShelf) $newShelf->increment('current_count');
            }
        }

        if ($request->has('rights_confirmed')) {
            $data['rights_confirmed']    = (bool) $request->rights_confirmed;
            $data['rights_confirmed_at'] = now();
        }

        $book->update($data);

        return redirect()->route('librarian.books.index')
            ->with('success', 'Book updated successfully!');
    }

    /**
     * Remove the specified book — and all its copies (same normalized title).
     */
    public function destroy(Book $book)
    {
        $institution = auth()->user()->institution;

        if ($book->institution_id !== $institution->id) {
            abort(403, 'This book does not belong to your institution.');
        }

        $normalize = fn ($s) => preg_replace('/\s+/u', ' ', strtolower(trim((string) $s)));
        $titleKey = $normalize($book->title);

        $copies = Book::where('institution_id', $institution->id)
            ->get()
            ->filter(fn ($b) => $normalize($b->title) === $titleKey);

        $deleted = 0;
        foreach ($copies as $copy) {
            if ($copy->shelf_number) {
                $shelf = Shelf::where('code', $copy->shelf_number)
                    ->where('institution_id', $institution->id)->first();
                if ($shelf) $shelf->decrement('current_count');
            }
            if ($copy->cover_image) Storage::disk('public')->delete($copy->cover_image);
            if ($copy->file_path)   Storage::disk('public')->delete($copy->file_path);
            $copy->delete();
            $deleted++;
        }

        return redirect()->route('librarian.books.index')
            ->with('success', $deleted > 1
                ? "{$deleted} copies deleted successfully!"
                : 'Book deleted successfully!');
    }

    /**
     * Approve a book.
     */
    public function approve(Book $book)
    {
        $institution = auth()->user()->institution;

        if ($book->institution_id !== $institution->id) {
            abort(403, 'This book does not belong to your institution.');
        }

        $book->update(['status' => 'approved']);

        LibraryNotificationHelper::bookApproved($book->institution_id, $book, auth()->user());
        app(NewBookNotifier::class)->notify($book);

        return redirect()->back()->with('success', 'Book approved successfully!');
    }

    /**
     * Reject a book.
     */
    public function reject(Request $request, Book $book)
    {
        $institution = auth()->user()->institution;

        if ($book->institution_id !== $institution->id) {
            abort(403, 'This book does not belong to your institution.');
        }

        $reason = $request->input('rejection_reason', 'No reason provided.');

        $book->update(['status' => 'rejected']);

        LibraryNotificationHelper::bookRejected($book->institution_id, $book, $reason);

        return redirect()->back()->with('success', 'Book rejected.');
    }
}