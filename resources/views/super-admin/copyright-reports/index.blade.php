@extends('layouts.super-admin')

@section('title', 'Copyright Reports')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="ti ti-flag text-red-600"></i> Copyright Reports
            </h1>
            <p class="text-sm text-gray-500 mt-1">Review reported books and decide action.</p>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 uppercase">Pending</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $counts['pending'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 uppercase">Resolved</p>
            <p class="text-2xl font-bold text-emerald-600">{{ $counts['resolved'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 uppercase">Dismissed</p>
            <p class="text-2xl font-bold text-gray-600">{{ $counts['dismissed'] }}</p>
        </div>
    </div>

    <form method="GET" class="mb-4 flex items-center gap-2">
        <label class="text-sm text-gray-600">Status:</label>
        <select name="status" class="border rounded-lg px-3 py-1.5 text-sm" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
            <option value="dismissed" {{ request('status') === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
        </select>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">#</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Book</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Reporter</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Reason</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Date</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($reports as $report)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">{{ $reports->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ $report->book->title ?? '[deleted]' }}</p>
                            <p class="text-xs text-gray-500">{{ $report->book->author ?? '' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-600">
                            {{ $report->reporter?->full_name ?? $report->reporter_email ?? 'Guest' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-600">{{ $report->reason_label }}</td>
                        <td class="px-4 py-3">
                            @if($report->status === 'pending')
                                <span class="px-2 py-0.5 rounded-full text-xs bg-yellow-100 text-yellow-700 font-semibold">Pending</span>
                            @elseif($report->status === 'resolved')
                                <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700 font-semibold">Resolved</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600 font-semibold">Dismissed</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ $report->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('super-admin.copyright-reports.show', $report->id) }}"
                               class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-red-100">
                                <i class="ti ti-eye"></i> Review
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                            <i class="ti ti-inbox text-4xl text-gray-300 mb-2 block"></i>
                            No copyright reports yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($reports->hasPages())
            <div class="px-4 py-3 border-t">{{ $reports->links() }}</div>
        @endif
    </div>
</div>
@endsection