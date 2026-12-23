@extends('layouts.super-admin')

@section('title', 'Copyright Report #' . $report->id)

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('super-admin.copyright-reports.index') }}" class="text-purple-600 hover:underline text-sm">
            <i class="ti ti-arrow-left"></i> Back to reports
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Copyright Report #{{ $report->id }}</h1>
                <p class="text-sm text-gray-500">Submitted {{ $report->created_at->diffForHumans() }}</p>
            </div>
            @if($report->status === 'pending')
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Pending</span>
            @elseif($report->status === 'resolved')
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Resolved</span>
            @else
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Dismissed</span>
            @endif
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <dt class="text-xs text-gray-500 uppercase">Book</dt>
                <dd class="font-semibold text-gray-800">{{ $report->book->title ?? '[deleted]' }}</dd>
                <dd class="text-xs text-gray-500">{{ $report->book->author ?? '' }}</dd>
                @if($report->book)
                    <a href="{{ route('library.show', $report->book->id) }}" target="_blank"
                       class="text-xs text-purple-600 hover:underline">View book →</a>
                @endif
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase">Reporter</dt>
                <dd class="font-semibold text-gray-800">
                    {{ $report->reporter?->full_name ?? $report->reporter_email ?? 'Guest' }}
                </dd>
                @if($report->reporter_email)
                    <dd class="text-xs text-gray-500">{{ $report->reporter_email }}</dd>
                @endif
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs text-gray-500 uppercase">Reason</dt>
                <dd class="font-semibold text-gray-800">{{ $report->reason_label }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs text-gray-500 uppercase">Details</dt>
                <dd class="text-sm text-gray-700 whitespace-pre-line bg-gray-50 rounded-lg p-3 mt-1">{{ $report->details }}</dd>
            </div>
        </dl>
    </div>

    @if($report->status === 'pending')
        <div class="grid md:grid-cols-2 gap-4">
            <form method="POST" action="{{ route('super-admin.copyright-reports.resolve', $report->id) }}"
                  class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5">
                @csrf
                <h2 class="font-semibold text-emerald-800 mb-3 flex items-center gap-2">
                    <i class="ti ti-check"></i> Resolve — take action
                </h2>
                <label class="flex items-center gap-2 text-sm text-gray-700 mb-3">
                    <input type="checkbox" name="takedown" value="1" class="w-4 h-4">
                    Take down the book (set status = rejected)
                </label>
                <label class="block text-xs text-gray-600 mb-1">Admin notes</label>
                <textarea name="admin_notes" rows="3" class="w-full border rounded-lg p-2 text-sm mb-3"
                          placeholder="Internal notes about your decision..."></textarea>
                <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded-lg font-semibold hover:bg-emerald-700">
                    Mark Resolved
                </button>
            </form>

            <form method="POST" action="{{ route('super-admin.copyright-reports.dismiss', $report->id) }}"
                  class="bg-gray-50 border border-gray-200 rounded-2xl p-5">
                @csrf
                <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="ti ti-x"></i> Dismiss — no action
                </h2>
                <p class="text-xs text-gray-500 mb-3">The report is not actionable or is invalid.</p>
                <label class="block text-xs text-gray-600 mb-1">Admin notes</label>
                <textarea name="admin_notes" rows="3" class="w-full border rounded-lg p-2 text-sm mb-3"
                          placeholder="Why are you dismissing this report?"></textarea>
                <button type="submit" class="w-full bg-gray-600 text-white py-2 rounded-lg font-semibold hover:bg-gray-700">
                    Dismiss Report
                </button>
            </form>
        </div>
    @else
        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200">
            <p class="text-sm text-gray-700">
                <strong>Resolved by:</strong> {{ $report->resolver?->full_name ?? '—' }}
                on {{ $report->resolved_at?->format('M j, Y H:i') }}
            </p>
            @if($report->admin_notes)
                <p class="text-sm text-gray-600 mt-2 whitespace-pre-line"><strong>Notes:</strong> {{ $report->admin_notes }}</p>
            @endif
        </div>
    @endif
</div>
@endsection