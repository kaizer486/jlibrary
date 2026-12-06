<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $query = Borrowing::where('institution_id', $institution->id)
            ->with(['book', 'user']);

        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->where('status', 'borrowed')
                    ->where('due_date', '<', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('book', function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%");
            });
        }

        $borrowings = $query->latest()->paginate(15)->appends($request->query());

        $members = User::where('institution_id', $institution->id)
            ->orderBy('full_name')
            ->get(['id', 'full_name']);

        $stats = [
            'total' => Borrowing::where('institution_id', $institution->id)->count(),
            'active' => Borrowing::where('institution_id', $institution->id)->where('status', 'borrowed')->count(),
            'overdue' => Borrowing::where('institution_id', $institution->id)
                ->where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count(),
            'returned' => Borrowing::where('institution_id', $institution->id)->where('status', 'returned')->count(),
        ];

        return view('institution.borrowings.index', compact('borrowings', 'members', 'stats'));
    }

    public function create(Request $request)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $bookId = $request->book_id;

        if ($bookId) {
            $book = Book::where('institution_id', $institution->id)
                ->where('status', 'approved')
                ->findOrFail($bookId);

            if ($book->isBorrowed()) {
                return redirect()->back()->with('error', 'This book is already borrowed.');
            }
        } else {
            $book = null;
        }

        $books = Book::where('institution_id', $institution->id)
            ->where('status', 'approved')
            ->whereDoesntHave('activeBorrowings')
            ->orderBy('title')
            ->get(['id', 'title', 'author']);

        $members = User::where('institution_id', $institution->id)
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'email']);

        return view('institution.borrowings.create', compact('book', 'books', 'members'));
    }

    public function store(Request $request)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'user_id' => 'required|exists:users,id',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $book = Book::where('institution_id', $institution->id)
            ->where('status', 'approved')
            ->findOrFail($validated['book_id']);

        if ($book->isBorrowed()) {
            return redirect()->back()
                ->with('error', 'This book is already borrowed.')
                ->withInput();
        }

        $user = User::where('institution_id', $institution->id)
            ->findOrFail($validated['user_id']);

        $borrowing = Borrowing::create([
            'book_id' => $book->id,
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'borrowed_at' => now(),
            'due_date' => $validated['due_date'],
            'status' => 'borrowed',
            'notes' => $validated['notes'] ?? null,
            'borrowed_by' => auth()->id(),
        ]);

        $book->update(['availability' => 'borrowed']);

        return redirect()->route('institution.borrowings.index')
            ->with('success', "Book '{$book->title}' borrowed by {$user->full_name}.");
    }

    public function show(Borrowing $borrowing)
    {
        $institution = auth()->user()->institution;

        if ($borrowing->institution_id !== $institution->id) {
            abort(403, 'This borrowing does not belong to your institution.');
        }

        $borrowing->load(['book', 'user', 'borrowedBy', 'returnedTo']);

        return view('institution.borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
        $institution = auth()->user()->institution;

        if ($borrowing->institution_id !== $institution->id) {
            abort(403, 'This borrowing does not belong to your institution.');
        }

        if ($borrowing->isReturned()) {
            return redirect()->back()->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'status' => 'returned',
                'returned_at' => now(),
                'returned_to' => auth()->id(),
            ]);

            $borrowing->book->update(['availability' => 'available']);
        });

        return redirect()->route('institution.borrowings.index')
            ->with('success', "Book '{$borrowing->book->title}' returned successfully.");
    }

    public function destroy(Borrowing $borrowing)
    {
        $institution = auth()->user()->institution;

        if ($borrowing->institution_id !== $institution->id) {
            abort(403, 'This borrowing does not belong to your institution.');
        }

        if ($borrowing->isReturned()) {
            return redirect()->back()->with('error', 'Cannot delete a returned borrowing.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->book->update(['availability' => 'available']);
            $borrowing->delete();
        });

        return redirect()->route('institution.borrowings.index')
            ->with('success', 'Borrowing cancelled successfully.');
    }

        /**
     * Print a single borrowing slip (one borrower).
     */
    public function printSlip(int $borrowingId)
    {
        $institution = $this->getAuthInstitution();

        $borrowing = \App\Models\Borrowing::where('institution_id', $institution->id)
            ->with(['user', 'book'])
            ->findOrFail($borrowingId);

        return view('institution.borrowings.print-slip', [
            'institution' => $institution,
            'title' => 'Borrowing Slip — ' . ($borrowing->user->full_name ?? 'Unknown'),
            'subtitle' => 'Issued ' . now()->format('M d, Y H:i'),
            'borrowings' => collect([$borrowing]),
        ]);
    }

    /**
     * Print a bulk borrowing slip (multiple borrowers, one page).
     * Accepts either ?ids[]=1&ids[]=2 (from checkboxes) or ?filter=active|overdue.
     */
    public function printBulk(\Illuminate\Http\Request $request)
    {
        $institution = $this->getAuthInstitution();

        $query = \App\Models\Borrowing::where('institution_id', $institution->id)
            ->with(['user', 'book']);

        if ($request->filled('ids') && is_array($request->input('ids'))) {
            $query->whereIn('id', $request->input('ids'));
        } elseif ($request->query('filter') === 'overdue') {
            $query->whereNull('returned_at')
                  ->where('due_date', '<', now());
        } elseif ($request->query('filter') === 'active') {
            $query->whereNull('returned_at');
        }

        $borrowings = $query->latest()->limit(200)->get();

        return view('institution.borrowings.print-slip', [
            'institution' => $institution,
            'title' => 'Borrowing Slip — Bulk (' . $borrowings->count() . ')',
            'subtitle' => 'Generated ' . now()->format('M d, Y H:i'),
            'borrowings' => $borrowings,
        ]);
        
    }
        private function getAuthInstitution(): \App\Models\Institution
    {
        $institution = auth()->user()->institution;
        abort_unless($institution, 403, 'You do not belong to any institution.');
        return $institution;
    }

    
}