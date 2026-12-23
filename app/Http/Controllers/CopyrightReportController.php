<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CopyrightReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CopyrightReportController extends Controller
{
    /** Public/user submission. */
    public function store(Request $request, $bookId)
    {
        $book = Book::find($bookId);
        if (!$book) abort(404, 'Book not found.');

        $request->validate([
            'reason'  => ['required', 'in:copyrighted_content,plagiarism,unauthorized_upload,impersonation,other'],
            'details' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $user = Auth::user();
        $email = $request->input('email') ?? $user?->email;

        if (!$email) {
            return back()->withInput()->with('error', 'Please provide your email so we can follow up.');
        }

        $alreadyReported = CopyrightReport::where('book_id', $book->id)
            ->where('status', 'pending')
            ->when($user, fn($q) => $q->where('reporter_id', $user->id))
            ->when(!$user, fn($q) => $q->where('reporter_email', $email))
            ->exists();

        if ($alreadyReported) {
            return back()->with('info', 'You have already reported this book. Our team is reviewing it.');
        }

        CopyrightReport::create([
            'book_id'        => $book->id,
            'reporter_id'    => $user?->id,
            'reporter_email' => $email,
            'reason'         => $request->reason,
            'details'        => $request->details,
            'status'         => 'pending',
        ]);

        return back()->with('success', 'Thank you. Your report has been submitted — our team will review it.');
    }

    /** Admin or Super Admin — listing. */
    public function index(Request $request)
    {
        $query = CopyrightReport::with(['book', 'reporter', 'resolver'])
            ->orderByDesc('created_at');

        if ($request->filled('status') && in_array($request->status, ['pending', 'resolved', 'dismissed'], true)) {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(20)->appends($request->query());

        $counts = [
            'pending'   => CopyrightReport::where('status', 'pending')->count(),
            'resolved'  => CopyrightReport::where('status', 'resolved')->count(),
            'dismissed' => CopyrightReport::where('status', 'dismissed')->count(),
        ];

        $view = $request->routeIs('super-admin.copyright-reports.*')
            ? 'super-admin.copyright-reports.index'
            : 'admin.copyright-reports.index';

        return view($view, compact('reports', 'counts'));
    }

    /** Admin or Super Admin — single report. */
    public function show($id)
    {
        $report = CopyrightReport::with(['book', 'reporter', 'resolver'])->findOrFail($id);

        $view = request()->routeIs('super-admin.copyright-reports.*')
            ? 'super-admin.copyright-reports.show'
            : 'admin.copyright-reports.show';

        return view($view, compact('report'));
    }

    /** Resolve (with optional takedown). */
    public function resolve(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'takedown'    => ['nullable', 'boolean'],
        ]);

        $report = CopyrightReport::with('book')->findOrFail($id);

        $report->update([
            'status'      => 'resolved',
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        if ($request->boolean('takedown') && $report->book) {
            $report->book->update(['status' => 'rejected']);
        }

        return back()->with('success', 'Report marked as resolved.');
    }

    /** Dismiss (no action). */
    public function dismiss(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $report = CopyrightReport::findOrFail($id);

        $report->update([
            'status'      => 'dismissed',
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Report dismissed.');
    }
}