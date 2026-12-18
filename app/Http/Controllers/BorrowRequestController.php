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
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BorrowRequestController extends Controller
{
    /* ============================================================
     * READER SIDE — unchanged
     * ============================================================ */

    public function create($book_id, $institution_id)
    {
        $book = Book::findOrFail($book_id);
        $institution = Institution::findOrFail($institution_id);

        if ($book->institution_id !== $institution->id) {
            abort(404);
        }

        $hasPending = BorrowRequest::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return redirect()
                ->route('institution.public.show', [$institution->id, $book->id])
                ->with('error', 'You already have a pending request for this book.');
        }

        $hasBorrowing = Borrowing::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->where('status', 'borrowed')
            ->exists();

        if ($hasBorrowing) {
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

        $borrowRequest = BorrowRequest::create([
            'book_id'        => $request->book_id,
            'user_id'        => Auth::id(),
            'institution_id' => $request->institution_id,
            'duration_days'  => $request->duration_days,
            'reason'         => $request->reason,
            'status'         => 'pending',
            'requested_at'   => now(),
        ]);

        // Notify librarians + institution admins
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
     * LIBRARIAN SIDE — LIST (with filters + sorting)
     * ============================================================ */

    public function index(Request $request)
    {
        $institution = auth()->user()->institution;
        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $query = BorrowRequest::where('institution_id', $institution->id)
            ->with(['book', 'user']);

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', fn($bq) => $bq->where('title', 'LIKE', "%{$search}%"))
                  ->orWhereHas('user', fn($uq) => $uq->where('full_name', 'LIKE', "%{$search}%")
                                                        ->orWhere('name', 'LIKE', "%{$search}%")
                                                        ->orWhere('email', 'LIKE', "%{$search}%"));
            });
        }

        // Sorting (whitelist column names to prevent SQL injection)
        $sortable = ['requested_at', 'duration_days', 'status', 'created_at'];
        $sort = in_array($request->get('sort'), $sortable) ? $request->get('sort') : 'requested_at';
        $dir  = $request->get('dir') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sort, $dir);

        $requests = $query->paginate(15)->appends($request->query());

        $stats = [
            'total'     => BorrowRequest::where('institution_id', $institution->id)->count(),
            'pending'   => BorrowRequest::where('institution_id', $institution->id)->where('status', 'pending')->count(),
            'approved'  => BorrowRequest::where('institution_id', $institution->id)->where('status', 'approved')->count(),
            'rejected'  => BorrowRequest::where('institution_id', $institution->id)->where('status', 'rejected')->count(),
            'cancelled' => BorrowRequest::where('institution_id', $institution->id)->where('status', 'cancelled')->count(),
        ];

        return view('librarian.borrow-requests.index', compact('requests', 'stats', 'sort', 'dir'));
    }

    /* ============================================================
     * APPROVE
     * ============================================================ */

    public function approve(Request $request, $id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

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

             $request->validate([
            'handed_over_by' => 'required|string|min:2|max:120',
              ], [
            'handed_over_by.required' => 'Enter the name of the person who handed over the book.',
            'handed_over_by.min'      => 'The name must be at least 2 characters.',
        ]);

        try {
            DB::beginTransaction();

            Borrowing::create([
                'book_id'        => $book->id,
                'user_id'        => $borrowRequest->user_id,
                'institution_id' => $borrowRequest->institution_id,
                'borrowed_at'    => now(),
                'due_date'       => now()->addDays($borrowRequest->duration_days),
                'status'         => 'borrowed',
                'notes'          => $borrowRequest->reason,
                'borrowed_by'    => auth()->id(),
                'handed_over_by' => trim($request->input('handed_over_by')),
            ]);

            $borrowRequest->update([
                'status'      => 'approved',
                'approved_at' => now(),
                'admin_notes' => $request->input('admin_notes') ?: trim($request->input('handed_over_by')),
            ]);

            $book->update(['availability' => 'borrowed']);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Borrow approve failed', ['request_id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Could not approve: ' . $e->getMessage());
        }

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

        return back()->with('success', "Request approved. '{$book->title}' is now borrowed.");
    }

    /* ============================================================
     * REJECT
     * ============================================================ */

    public function reject(Request $request, $id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
            ->with(['book', 'user'])
            ->findOrFail($id);

        if (!$borrowRequest->isPending()) {
            return back()->with('error', 'This request has already been ' . $borrowRequest->status . '.');
        }

        $request->validate(['admin_notes' => 'required|string|max:1000']);

        $borrowRequest->update([
            'status'      => 'rejected',
            'rejected_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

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

    /* ============================================================
     * EXTEND (approved only)
     * ============================================================ */

    public function extend(Request $request, $id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
            ->with(['book', 'user'])
            ->findOrFail($id);

        if (!$borrowRequest->isApproved()) {
            return back()->with('error', 'Only approved requests can be extended.');
        }

        $request->validate([
            'extra_days'      => 'required|integer|in:7,14,21,30',
            'extension_reason'=> 'required|string|max:1000',
        ]);

        $borrowing = $borrowRequest->activeBorrowing();
        if (!$borrowing) {
            return back()->with('error', 'No active borrowing found for this request.');
        }

        try {
            DB::beginTransaction();

            $borrowRequest->update([
                'duration_days'    => $borrowRequest->duration_days + (int) $request->extra_days,
                'extended_at'      => now(),
                'extension_reason' => $request->extension_reason,
            ]);

            $borrowing->update([
                'due_date' => $borrowing->due_date->addDays((int) $request->extra_days),
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Borrow extend failed', ['request_id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Could not extend: ' . $e->getMessage());
        }

        Notification::create([
            'user_id' => $borrowRequest->user_id,
            'type'    => 'borrow_request_extended',
            'title'   => 'Borrow Extended',
            'message' => "Your borrow of \"{$borrowRequest->book->title}\" was extended by {$request->extra_days} days. New due date: " . $borrowing->due_date->format('M d, Y'),
            'link'    => route('institution.public.show', [$borrowRequest->institution_id, $borrowRequest->book_id]),
            'is_read' => false,
        ]);

        return back()->with('success', "Request extended by {$request->extra_days} days.");
    }

    /* ============================================================
     * CANCEL (approved → cancelled)
     * ============================================================ */

    public function cancel(Request $request, $id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
            ->with(['book', 'user'])
            ->findOrFail($id);

        if (!in_array($borrowRequest->status, ['approved', 'pending'])) {
            return back()->with('error', 'This request cannot be cancelled.');
        }

        try {
            DB::beginTransaction();

            $borrowing = $borrowRequest->activeBorrowing();
            if ($borrowing) {
                $borrowing->update(['status' => 'returned', 'returned_at' => now()]);
                $borrowRequest->book->update(['availability' => 'available']);
            }

            $borrowRequest->update([
                'status'       => 'cancelled',
                'cancelled_at' => now(),
                'admin_notes'  => $request->input('admin_notes', $borrowRequest->admin_notes),
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Could not cancel: ' . $e->getMessage());
        }

        Notification::create([
            'user_id' => $borrowRequest->user_id,
            'type'    => 'borrow_request_cancelled',
            'title'   => 'Borrow Request Cancelled',
            'message' => "Your borrow request for \"{$borrowRequest->book->title}\" was cancelled.",
            'link'    => route('institution.public.show', [$borrowRequest->institution_id, $borrowRequest->book_id]),
            'is_read' => false,
        ]);

        return back()->with('success', 'Request cancelled.');
    }

    /* ============================================================
     * REOPEN (rejected / cancelled → pending)
     * ============================================================ */

    public function reopen(Request $request, $id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
            ->findOrFail($id);

        if (!in_array($borrowRequest->status, ['rejected', 'cancelled'])) {
            return back()->with('error', 'Only rejected or cancelled requests can be reopened.');
        }

        $borrowRequest->update([
            'status'      => 'pending',
            'rejected_at' => null,
            'cancelled_at'=> null,
            'admin_notes' => null,
        ]);

        return back()->with('success', 'Request reopened as pending.');
    }

    /* ============================================================
     * FULFILL (approved → returned via Borrowing)
     * ============================================================ */

    public function fulfill(Request $request, $id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
            ->with('book')
            ->findOrFail($id);

        if (!$borrowRequest->isApproved()) {
            return back()->with('error', 'Only approved requests can be marked fulfilled.');
        }

        $borrowing = $borrowRequest->activeBorrowing();
        if (!$borrowing) {
            return back()->with('error', 'No active borrowing found.');
        }

        try {
            DB::beginTransaction();

            $borrowing->update([
                'status'      => 'returned',
                'returned_at' => now(),
                'returned_to' => auth()->id(),
            ]);

            $borrowRequest->book->update(['availability' => 'available']);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Could not mark as fulfilled: ' . $e->getMessage());
        }

        return back()->with('success', "Book '{$borrowRequest->book->title}' returned.");
    }

    /* ============================================================
     * MESSAGE (send notification to reader)
     * ============================================================ */

public function message(Request $request, $id)
{
    $institution = auth()->user()->institution;
    if (!$institution) abort(403);

    $borrowRequest = BorrowRequest::where('institution_id', $institution->id)
        ->with('book')
        ->findOrFail($id);

    $request->validate(['message' => 'required|string|max:1000']);

    $sender = auth()->user();

    Notification::create([
        'user_id' => $borrowRequest->user_id,
        'type'    => 'borrow_request_message',
        'title'   => 'Message from ' . ($sender->full_name ?? 'Librarian'),
        'message' => $request->message . ' — re: "' . $borrowRequest->book->title . '"',
        'link'    => route('institution.public.show', [$borrowRequest->institution_id, $borrowRequest->book_id]),
        'data'    => json_encode([
            'type'              => 'borrow_request_message',
            'borrow_request_id' => $borrowRequest->id,
            'book_id'           => $borrowRequest->book_id,
            'institution_id'    => $borrowRequest->institution_id,
            'sender_id'         => $sender->id,              
            'sender_name'       => $sender->full_name,       
            'sender_role'       => $sender->getRoleLabel(),  
        ]),
        'is_read' => false,
    ]);

    return back()->with('success', 'Message sent to reader.');
}
    /* ============================================================
     * DESTROY (delete rejected/cancelled only)
     * ============================================================ */

    public function destroy($id)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $borrowRequest = BorrowRequest::where('institution_id', $institution->id)->findOrFail($id);

        if (!in_array($borrowRequest->status, ['rejected', 'cancelled'])) {
            return back()->with('error', 'Only rejected or cancelled requests can be deleted.');
        }

        $borrowRequest->delete();
        return back()->with('success', 'Request deleted.');
    }

    /* ============================================================
     * BULK ACTION
     * ============================================================ */

    public function bulkAction(Request $request)
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'integer',
        ]);

        $requests = BorrowRequest::where('institution_id', $institution->id)
            ->whereIn('id', $request->ids)
            ->get();

        $count = 0;
        foreach ($requests as $r) {
            try {
                               match ($request->action) {
                    'approve' => $r->isPending() ? $this->approveOne($r, $request->input('handed_over_by', 'Bulk approval')) : null,
                    'reject'  => $r->isPending() ? $r->update(['status' => 'rejected', 'rejected_at' => now(), 'admin_notes' => $request->input('admin_notes', 'Bulk rejected')]) : null,
                    'delete'  => in_array($r->status, ['rejected', 'cancelled']) ? $r->delete() : null,
                };
                $count++;
            } catch (\Throwable $e) {
                Log::warning('Bulk action failed for ' . $r->id, ['error' => $e->getMessage()]);
            }
        }

        return back()->with('success', "{$count} request(s) processed.");
    }

    /**
     * Approve helper for bulk.
     */
        protected function approveOne(BorrowRequest $borrowRequest, ?string $handedOverBy = null): void
    {
        $book = $borrowRequest->book;
        if (!$book || !$book->isAvailableToBorrow()) return;

        DB::beginTransaction();
        try {
            Borrowing::create([
                'book_id'        => $book->id,
                'user_id'        => $borrowRequest->user_id,
                'institution_id' => $borrowRequest->institution_id,
                'borrowed_at'    => now(),
                'due_date'       => now()->addDays($borrowRequest->duration_days),
                'status'         => 'borrowed',
                              'borrowed_by'    => auth()->id(),
                'handed_over_by' => $handedOverBy,
            ]);
            $borrowRequest->update(['status' => 'approved', 'approved_at' => now(), 'admin_notes' => $handedOverBy]);
            $book->update(['availability' => 'borrowed']);
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /* ============================================================
     * CSV EXPORT
     * ============================================================ */

    public function exportCsv(Request $request): StreamedResponse
    {
        $institution = auth()->user()->institution;
        if (!$institution) abort(403);

        $query = BorrowRequest::where('institution_id', $institution->id)->with(['book', 'user']);

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', fn($bq) => $bq->where('title', 'LIKE', "%{$search}%"))
                  ->orWhereHas('user', fn($uq) => $uq->where('full_name', 'LIKE', "%{$search}%"));
            });
        }

        $filename = 'borrow-requests-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Book', 'Author', 'Reader', 'Email', 'Duration (days)', 'Status', 'Requested', 'Approved', 'Rejected', 'Admin Notes']);

            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->id,
                        $r->book?->title ?? '(deleted)',
                        $r->book?->author ?? '',
                        $r->user?->full_name ?? $r->user?->name ?? '',
                        $r->user?->email ?? '',
                        $r->duration_days,
                        $r->status,
                        $r->requested_at?->format('Y-m-d H:i'),
                        $r->approved_at?->format('Y-m-d H:i'),
                        $r->rejected_at?->format('Y-m-d H:i'),
                        $r->admin_notes,
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}