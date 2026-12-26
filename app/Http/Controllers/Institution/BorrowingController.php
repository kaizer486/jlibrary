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
            ->with(['book', 'user.enrollmentRow.programme']);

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

                $borrowing->load(['book', 'user.enrollmentRow.programme', 'borrowedBy', 'returnedTo']);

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
/**
 * Undo a "returned" mark — put the borrowing back to active (borrowed).
 */
public function unmarkReturned(Borrowing $borrowing)
{
    $institution = auth()->user()->institution;

    if (!$institution || $borrowing->institution_id !== $institution->id) {
        abort(403, 'This borrowing does not belong to your institution.');
    }

    if (!$borrowing->isReturned()) {
        return redirect()->back()->with('error', 'This book is not marked as returned.');
    }

    // If the book has since been borrowed by someone else, don't allow reopening —
    // otherwise we'd have two active borrowings for the same book.
    $otherActive = Borrowing::where('book_id', $borrowing->book_id)
        ->where('institution_id', $institution->id)
        ->where('id', '!=', $borrowing->id)
        ->where('status', 'borrowed')
        ->exists();

    if ($otherActive) {
        return redirect()->back()
            ->with('error', 'Cannot reopen — this book is currently borrowed by someone else.');
    }

    DB::transaction(function () use ($borrowing) {
        $borrowing->update([
            'status'      => 'borrowed',
            'returned_at' => null,
            'returned_to' => null,
        ]);

        // Mark the book as borrowed again
        $borrowing->book->update(['availability' => 'borrowed']);
    });

    return redirect()->back()
        ->with('success', "Book '{$borrowing->book->title}' marked as borrowed again.");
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
            ->with(['user', 'book', 'borrowedBy'])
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
    ->with(['user', 'book', 'borrowedBy']);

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
    /**
     * ─────────────────────────────────────────────────────────────
     * MY BORROWINGS (Member-facing view)
     * ─────────────────────────────────────────────────────────────
     * Shows ONLY the authenticated user's own borrowings, scoped to
     * the institution they belong to. Separate from admin index().
     */
    public function myBorrowings(Request $request)
    {
        $user        = auth()->user();
        $institution = $user->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $query = Borrowing::where('user_id', $user->id)
            ->where('institution_id', $institution->id)
            ->with(['book', 'book.institution']);

        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->where('status', 'borrowed')
                      ->where('due_date', '<', now());
            } elseif ($request->status === 'active') {
                $query->where('status', 'borrowed')
                      ->where('due_date', '>=', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('book', function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('author', 'LIKE', "%{$search}%");
            });
        }

        $borrowings = $query->latest('borrowed_at')
            ->paginate(20)
            ->appends($request->query());

        // Member-scoped stats
        $activeCount = Borrowing::where('user_id', $user->id)
            ->where('institution_id', $institution->id)
            ->where('status', 'borrowed')
            ->count();

        $overdueCount = Borrowing::where('user_id', $user->id)
            ->where('institution_id', $institution->id)
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->count();

        $dueThisWeek = Borrowing::where('user_id', $user->id)
            ->where('institution_id', $institution->id)
            ->where('status', 'borrowed')
            ->whereBetween('due_date', [now(), now()->addDays(7)])
            ->count();

        $returnedCount = Borrowing::where('user_id', $user->id)
            ->where('institution_id', $institution->id)
            ->where('status', 'returned')
            ->count();

        // Borrowing-related messages
        $rawMessages = \App\Models\Notification::where('user_id', $user->id)
            ->whereIn('type', [
                'borrow_request_message',
                'borrow_request_extended',
                'borrow_request_approved',
                'borrow_request_rejected',
                'borrow_request_cancelled',
                'borrowing_return_requested',
            ])
            ->latest()
            ->limit(30)
            ->get();

        $messages = $rawMessages->map(function ($msg) use ($institution) {
            $data = $msg->data ?? [];

            $instName = $institution->name;
            if (!empty($data['institution_id'])) {
                $instName = \App\Models\Institution::find($data['institution_id'])?->name ?? $instName;
            }

            $senderName = $data['sender_name'] ?? null;
            if (!$senderName && !empty($data['sender_id'])) {
                $senderName = \App\Models\User::find($data['sender_id'])?->full_name;
            }

            return (object) [
                'id'               => $msg->id,
                'type'             => $msg->type,
                'title'            => $msg->title,
                'message'          => $msg->message,
                'is_read'          => $msg->is_read,
                'created_at'       => $msg->created_at,
                'institution_name' => $instName,
                'sender_name'      => $senderName ?? 'Library Staff',
                'sender_role'      => $data['sender_role'] ?? 'Librarian',
            ];
        });

        $unreadMessageCount = $messages->where('is_read', false)->count();

        return view('institution.my-borrowings', compact(
            'borrowings',
            'institution',
            'activeCount',
            'overdueCount',
            'dueThisWeek',
            'returnedCount',
            'messages',
            'unreadMessageCount'
        ));
    }
/**
 * Clear ALL borrowing records for this institution (danger).
 * Releases any still-borrowed books back to available before deleting.
 */
public function clearAll(Request $request)
{
    $institution = auth()->user()->institution;

    if (!$institution) {
        abort(403, 'You do not belong to any institution.');
    }

    // Extra safety: require a POSTed confirmation token
    if ($request->input('confirm') !== 'CLEAR') {
        return redirect()->route('institution.borrowings.index')
            ->with('error', 'Confirmation failed. Nothing was deleted.');
    }

    $deleted = 0;

    DB::transaction(function () use ($institution, &$deleted) {
        // Release books that are still marked borrowed
        $activeBookIds = Borrowing::where('institution_id', $institution->id)
            ->where('status', 'borrowed')
            ->pluck('book_id')
            ->unique();

        if ($activeBookIds->isNotEmpty()) {
            Book::whereIn('id', $activeBookIds)
                ->where('institution_id', $institution->id)
                ->update(['availability' => 'available']);
        }

        $deleted = Borrowing::where('institution_id', $institution->id)->delete();
    });

    return redirect()->route('institution.borrowings.index')
        ->with('success', "All {$deleted} borrowing record(s) were deleted.");
}
    /**
     * Member requests to return a book — notifies institution librarians & admins.
     */
    public function requestReturn($borrowingId)
    {
        $user        = auth()->user();
        $institution = $user->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $borrowing = Borrowing::where('user_id', $user->id)
            ->where('institution_id', $institution->id)
            ->findOrFail($borrowingId);

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'This book is not currently on loan.');
        }

        $recipients = \App\Models\User::where('institution_id', $institution->id)
            ->where(function ($q) {
                $q->whereHas('roles', fn ($r) => $r->where('name', 'librarian'))
                  ->orWhere('is_institution_admin', 1);
            })
            ->get();

        foreach ($recipients as $recipient) {
            \App\Models\Notification::create([
                'user_id' => $recipient->id,
                'type'    => 'borrowing_return_requested',
                'title'   => 'Return Request',
                'message' => "{$user->full_name} requested to return \"{$borrowing->book->title}\"",
                'link'    => route('institution.borrowings.index'),
                'data'    => json_encode([
                    'type'           => 'borrowing_return_requested',
                    'borrowing_id'   => $borrowing->id,
                    'book_id'        => $borrowing->book_id,
                    'institution_id' => $institution->id,
                    'sender_id'      => $user->id,
                    'sender_name'    => $user->full_name,
                    'sender_role'    => 'Member',
                ]),
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Return request sent. The librarian will confirm once received.');
    }

    /**
     * Mark borrowing-related messages as read.
     */
    public function markMessagesRead()
    {
        \App\Models\Notification::where('user_id', auth()->id())
            ->whereIn('type', [
                'borrow_request_message',
                'borrow_request_extended',
                'borrow_request_approved',
                'borrow_request_rejected',
                'borrow_request_cancelled',
                'borrowing_return_requested',
            ])
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Messages marked as read.');
    }
    
}