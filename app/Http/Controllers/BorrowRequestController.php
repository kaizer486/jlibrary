<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Institution;
use App\Models\BorrowRequest;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowRequestController extends Controller
{
    /* ============================================================
     * READER SIDE
     * ============================================================ */

    public function create($book_id, $institution_id)
    {
        $book = Book::findOrFail($book_id);
        $institution = Institution::findOrFail($institution_id);

        if ($book->institution_id !== $institution->id) {
            abort(404);
        }

        $hasPendingRequest = BorrowRequest::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingRequest) {
            return redirect()
                ->route('institution.public.show', [$institution->id, $book->id])
                ->with('error', 'You already have a pending request for this book.');
        }

        $hasActiveBorrowing = Borrowing::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->where('status', 'borrowed')
            ->exists();

        if ($hasActiveBorrowing) {
            return redirect()
                ->route('institution.public.show', [$institution->id, $book->id])
                ->with('error', 'You already have this book borrowed.');
        }

        if (!$book->isAvailableToBorrow()) {
            return redirect()
                ->route('institution.public.show', [$institution->id, $book->id])
                ->with('error', 'This book is not available for borrowing right now.');
        }

        return view('institution.public.borrow-request', compact('book', 'institution'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id'        => 'required|exists:books,id',
            'institution_id' => 'required|exists:institutions,id',
            'duration_days'  => 'required|integer|in:7,14,21,30',
            'reason'         => 'required|string|min:10|max:1000',
            'terms'          => 'required|accepted',
        ]);

        $existingRequest = BorrowRequest::where('book_id', $request->book_id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existingRequest) {
            return redirect()
                ->route('institution.public.show', [$request->institution_id, $request->book_id])
                ->with('error', 'You already have a pending or approved request for this book.');
        }

        $existingBorrowing = Borrowing::where('book_id', $request->book_id)
            ->where('user_id', Auth::id())
            ->where('status', 'borrowed')
            ->exists();

        if ($existingBorrowing) {
            return redirect()
                ->route('institution.public.show', [$request->institution_id, $request->book_id])
                ->with('error', 'You already have this book borrowed.');
        }

        // Create the request
        $borrowRequest = BorrowRequest::create([
            'book_id'        => $request->book_id,
            'user_id'        => Auth::id(),
            'institution_id' => $request->institution_id,
            'duration_days'  => $request->duration_days,
            'reason'         => $request->reason,
            'status'         => 'pending',
            'requested_at'   => now(),
        ]);

        // ==========================================
        // NOTIFY LIBRARIANS + INSTITUTION ADMINS
        // ==========================================
        $book = Book::find($request->book_id);
        $requester = Auth::user();

        $recipients = \App\Models\User::where('institution_id', $request->institution_id)
            ->where(function ($q) {
                $q->whereHas('roles', fn($r) => $r->where('name', 'librarian'))
                  ->orWhere('is_institution_admin', 1);
            })
            ->get();

        foreach ($recipients as $recipient) {
            Notification::create([
                'user_id' => $recipient->id,
                'type'    => 'borrow_request',
                'title'   => 'New Borrow Request',
                'message' => "{$requester->full_name} requested to borrow \"{$book->title}\"",
                'link'    => route('librarian.borrow-requests.index'),
                'data'    => json_encode([
                    'type'              => 'borrow_request',
                    'borrow_request_id' => $borrowRequest->id,
                    'book_id'           => $book->id,
                    'institution_id'    => $request->institution_id,
                    'link'              => route('librarian.borrow-requests.index'),
                ]),
                'is_read' => false,
            ]);
        }

        return redirect()
            ->route('institution.public.show', [$request->institution_id, $request->book_id])
            ->with('success', 'Your borrow request has been submitted. Please wait for librarian approval.');
    }

    /* ============================================================
     * LIBRARIAN SIDE
     * ============================================================ */

    public function index(Request $request)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $query = BorrowRequest::where('institution_id', $institution->id)
            ->with(['book', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', fn($bq) => $bq->where('title', 'LIKE', "%{$search}%"))
                  ->orWhereHas('user', fn($uq) => $uq->where('full_name', 'LIKE', "%{$search}%")
                                                        ->orWhere('name', 'LIKE', "%{$search}%")
                                                        ->orWhere('email', 'LIKE', "%{$search}%"));
            });
        }

        $requests = $query->latest('requested_at')
            ->paginate(15)
            ->appends($request->query());

        $stats = [
            'total'    => BorrowRequest::where('institution_id', $institution->id)->count(),
            'pending'  => BorrowRequest::where('institution_id', $institution->id)->where('status', 'pending')->count(),
            'approved' => BorrowRequest::where('institution_id', $institution->id)->where('status', 'approved')->count(),
            'rejected' => BorrowRequest::where('institution_id', $institution->id)->where('status', 'rejected')->count(),
        ];

        return view('librarian.borrow-requests.index', compact('requests', 'stats'));
    }

    public function approve(Request $request, $id)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403);
        }

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
            ->with('book')
            ->findOrFail($id);

        if (!$borrowRequest->isPending()) {
            return back()->with('error', 'This request has already been ' . $borrowRequest->status . '.');
        }

        $book = $borrowRequest->book;

        if (!$book) {
            return back()->with('error', 'The book for this request no longer exists.');
        }

        if (!$book->isAvailableToBorrow()) {
            return back()->with('error', "Book '{$book->title}' is no longer available for borrowing.");
        }

        DB::transaction(function () use ($borrowRequest, $book, $request) {
            Borrowing::create([
                'book_id'        => $book->id,
                'user_id'        => $borrowRequest->user_id,
                'institution_id' => $borrowRequest->institution_id,
                'borrowed_at'    => now(),
                'due_date'       => now()->addDays($borrowRequest->duration_days),
                'status'         => 'borrowed',
                'notes'          => $borrowRequest->reason,
                'borrowed_by'    => auth()->id(),
            ]);

            $borrowRequest->update([
                'status'      => 'approved',
                'approved_at' => now(),
                'admin_notes' => $request->input('admin_notes'),
            ]);

            $book->update(['availability' => 'borrowed']);

            if ($book->copies_available > 0) {
                $book->decrement('copies_available');
            }
        });

        // Notify the reader
        Notification::create([
            'user_id' => $borrowRequest->user_id,
            'type'    => 'borrow_request_approved',
            'title'   => 'Borrow Request Approved',
            'message' => "Your request to borrow \"{$book->title}\" has been approved. Due: " . now()->addDays($borrowRequest->duration_days)->format('M d, Y'),
            'link'    => route('institution.public.show', [$borrowRequest->institution_id, $book->id]),
            'data'    => json_encode([
                'type'              => 'borrow_request_approved',
                'borrow_request_id' => $borrowRequest->id,
                'book_id'           => $book->id,
                'institution_id'    => $borrowRequest->institution_id,
            ]),
            'is_read' => false,
        ]);

        return back()->with('success', "Request approved. '{$book->title}' is now borrowed by {$borrowRequest->user->full_name}.");
    }

    public function reject(Request $request, $id)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403);
        }

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
            ->with(['book', 'user'])
            ->findOrFail($id);

        if (!$borrowRequest->isPending()) {
            return back()->with('error', 'This request has already been ' . $borrowRequest->status . '.');
        }

        $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        $borrowRequest->update([
            'status'      => 'rejected',
            'rejected_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        // Notify the reader
        Notification::create([
            'user_id' => $borrowRequest->user_id,
            'type'    => 'borrow_request_rejected',
            'title'   => 'Borrow Request Rejected',
            'message' => "Your request to borrow \"{$borrowRequest->book->title}\" was rejected. Reason: {$request->admin_notes}",
            'link'    => route('institution.public.show', [$borrowRequest->institution_id, $borrowRequest->book_id]),
            'data'    => json_encode([
                'type'              => 'borrow_request_rejected',
                'borrow_request_id' => $borrowRequest->id,
                'book_id'           => $borrowRequest->book_id,
                'institution_id'    => $borrowRequest->institution_id,
            ]),
            'is_read' => false,
        ]);

        return back()->with('success', "Request rejected. {$borrowRequest->user->full_name} will be notified.");
    }
}