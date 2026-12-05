<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    /**
     * Display a listing of borrowings.
     */
    public function index(Request $request)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $query = Borrowing::where('institution_id', $institution->id)
            ->with(['book', 'user']);

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->where('status', 'borrowed')
                    ->where('due_date', '<', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Search by book title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('book', function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%");
            });
        }

        $borrowings = $query->latest()->paginate(15)->appends($request->query());

        // Get members for filter dropdown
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

        return view('librarian.borrowings.index', compact('borrowings', 'members', 'stats'));
    }

    /**
     * Show form to borrow a book.
     */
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

            // Check if book is already borrowed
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

        return view('librarian.borrowings.create', compact('book', 'books', 'members'));
    }

    /**
     * Store a new borrowing.
     */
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

        // Check if book exists in this institution
        $book = Book::where('institution_id', $institution->id)
            ->where('status', 'approved')
            ->findOrFail($validated['book_id']);

        // Check if book is already borrowed
        if ($book->isBorrowed()) {
            return redirect()->back()
                ->with('error', 'This book is already borrowed.')
                ->withInput();
        }

        // Check if user belongs to this institution
        $user = User::where('institution_id', $institution->id)
            ->findOrFail($validated['user_id']);

        // Create borrowing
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

        // Update book availability (fixed column)
        $book->update(['availability' => 'borrowed']);

        return redirect()->route('librarian.borrowings.index')
            ->with('success', "Book '{$book->title}' borrowed by {$user->full_name}.");
    }

    /**
     * Return a borrowed book.
     */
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
            // Update borrowing
            $borrowing->update([
                'status' => 'returned',
                'returned_at' => now(),
                'returned_to' => auth()->id(),
            ]);

            // Update book availability (fixed column)
            $borrowing->book->update(['availability' => 'available']);
        });

        return redirect()->route('librarian.borrowings.index')
            ->with('success', "Book '{$borrowing->book->title}' returned successfully.");
    }

    /**
     * Show borrowing details.
     */
    public function show(Borrowing $borrowing)
    {
        $institution = auth()->user()->institution;

        if ($borrowing->institution_id !== $institution->id) {
            abort(403, 'This borrowing does not belong to your institution.');
        }

        $borrowing->load(['book', 'user', 'borrowedBy', 'returnedTo']);

        return view('librarian.borrowings.show', compact('borrowing'));
    }

    /**
     * Cancel/delete a borrowing.
     */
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
            // Update book availability (fixed column)
            $borrowing->book->update(['availability' => 'available']);

            // Delete borrowing
            $borrowing->delete();
        });

        return redirect()->route('librarian.borrowings.index')
            ->with('success', 'Borrowing cancelled successfully.');
    }

    /**
     * Reader requests to return a book.
     */
    public function requestReturn($borrowingId)
    {
        $user = auth()->user();
        $borrowing = Borrowing::where('user_id', $user->id)->findOrFail($borrowingId);

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'This book is not currently on loan.');
        }

        // Notify librarians + institution admins
        $institution = $borrowing->book?->institution;
        if ($institution) {
            $recipients = \App\Models\User::where('institution_id', $institution->id)
                ->where(function ($q) {
                    $q->whereHas('roles', fn($r) => $r->where('name', 'librarian'))
                      ->orWhere('is_institution_admin', 1);
                })
                ->get();

            foreach ($recipients as $recipient) {
                \App\Models\Notification::create([
                    'user_id' => $recipient->id,
                    'type'    => 'borrowing_return_requested',
                    'title'   => 'Return Request',
                    'message' => "{$user->full_name} requested to return \"{$borrowing->book->title}\"",
                    'link'    => route('librarian.borrowings.index'),
                    'data'    => json_encode([
                        'type'           => 'borrowing_return_requested',
                        'borrowing_id'   => $borrowing->id,
                        'book_id'        => $borrowing->book_id,
                        'institution_id' => $institution->id,
                        'sender_id'      => $user->id,
                        'sender_name'    => $user->full_name,
                    ]),
                    'is_read' => false,
                ]);
            }
        }

        return back()->with('success', 'Return request sent. The librarian will confirm once received.');
    }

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

    /**
     * My Borrowings (User view).
     */
    public function myBorrowings(Request $request)
    {
        $user = auth()->user();

        $query = Borrowing::where('user_id', $user->id)
            ->with(['book', 'book.institution']);

        $selectedInstitutionId = $request->get('institution');
        if ($selectedInstitutionId && $selectedInstitutionId !== 'all') {
            $query->whereHas('book', fn($q) => $q->where('institution_id', $selectedInstitutionId));
        }

        $borrowings = $query->latest('borrowed_at')->paginate(20)->appends($request->query());

        $activeCount = Borrowing::where('user_id', $user->id)
            ->where('status', 'borrowed')->count();

        $overdueCount = Borrowing::where('user_id', $user->id)
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())->count();

        $dueThisWeek = Borrowing::where('user_id', $user->id)
            ->where('status', 'borrowed')
            ->whereBetween('due_date', [now(), now()->addDays(7)])->count();

        $institutions = \App\Models\Institution::whereIn('id',
            Borrowing::where('user_id', $user->id)
                ->join('books', 'borrowings.book_id', '=', 'books.id')
                ->whereNotNull('books.institution_id')
                ->distinct()
                ->pluck('books.institution_id')
        )->get(['id', 'name']);

        // Enriched message fetch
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

        $messages = $rawMessages->map(function ($msg) {
            $data = $msg->data ?? [];
            
            $institution = null;
            if (!empty($data['institution_id'])) {
                $institution = \App\Models\Institution::find($data['institution_id']);
            }
            
            $senderName = $data['sender_name'] ?? null;
            if (!$senderName && !empty($data['sender_id'])) {
                $sender = \App\Models\User::find($data['sender_id']);
                $senderName = $sender?->full_name;
            }
            
            return (object) [
                'id'                => $msg->id,
                'type'              => $msg->type,
                'title'             => $msg->title,
                'message'           => $msg->message,
                'is_read'           => $msg->is_read,
                'created_at'        => $msg->created_at,
                'institution_name'  => $institution?->name ?? 'Unknown Institution',
                'sender_name'       => $senderName ?? 'Library Staff',
                'sender_role'       => $data['sender_role'] ?? 'Librarian',
            ];
        });

        $unreadMessageCount = $messages->where('is_read', false)->count();

        return view('user.borrowings.index', compact(
            'borrowings',
            'activeCount',
            'overdueCount',
            'dueThisWeek',
            'institutions',
            'selectedInstitutionId',
            'messages',
            'unreadMessageCount'
        ));
    }
}