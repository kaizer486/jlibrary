@extends('layouts.librarian')

@section('title', 'Borrow Requests')
@section('page-title', '📋 Borrow Requests')

@section('content')

<div class="max-w-7xl mx-auto">
    
    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-slate-900 border border-slate-700 rounded-xl p-4 border-l-4 border-purple-500">
            <p class="text-2xl font-bold text-white">{{ $stats['total'] }}</p>
            <p class="text-xs text-slate-400">📚 Total Requests</p>
        </div>
        <div class="bg-slate-900 border border-slate-700 rounded-xl p-4 border-l-4 border-amber-500">
            <p class="text-2xl font-bold text-amber-400">{{ $stats['pending'] }}</p>
            <p class="text-xs text-slate-400">⏳ Pending</p>
        </div>
        <div class="bg-slate-900 border border-slate-700 rounded-xl p-4 border-l-4 border-emerald-500">
            <p class="text-2xl font-bold text-emerald-400">{{ $stats['approved'] }}</p>
            <p class="text-xs text-slate-400">✅ Approved</p>
        </div>
        <div class="bg-slate-900 border border-slate-700 rounded-xl p-4 border-l-4 border-red-500">
            <p class="text-2xl font-bold text-red-400">{{ $stats['rejected'] }}</p>
            <p class="text-xs text-slate-400">❌ Rejected</p>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" placeholder="Search by book or user..." 
                       value="{{ request('search') }}"
                       class="search-bar">
            </div>
            <select name="status" class="search-bar w-auto">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
            </select>
            <button type="submit" class="btn-library">
                <i class="ti ti-search"></i> Filter
            </button>
            <a href="{{ route('librarian.borrow-requests.index') }}" class="bg-slate-800 text-slate-400 px-4 py-2 rounded-lg hover:bg-slate-700 transition border border-slate-700">
                <i class="ti ti-x"></i> Clear
            </a>
        </form>
    </div>

    <!-- Requests Table -->
    @if($requests->count() > 0)
        <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-800/50 text-left border-b border-slate-700">
                            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Book</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">User</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Duration</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Requested</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($requests as $borrowRequest)
                            <tr class="hover:bg-slate-800/50 transition">
                                <td class="px-4 py-3">
                                    <div>
                                        <span class="font-medium text-white">{{ Str::limit($borrowRequest->book->title ?? 'Deleted book', 25) }}</span>
                                        <p class="text-xs text-slate-500">by {{ $borrowRequest->book->author ?? 'Unknown' }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div>
                                        <span class="text-slate-300">{{ $borrowRequest->user->full_name ?? $borrowRequest->user->name ?? 'Unknown' }}</span>
                                        <p class="text-xs text-slate-500">{{ $borrowRequest->user->email ?? '' }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-400">{{ $borrowRequest->duration_days }} days</td>
                                <td class="px-4 py-3 text-slate-400">{{ $borrowRequest->created_at->format('M d, Y') }}</td>
                                <td class="px-4 py-3">
                                    {!! $borrowRequest->status_badge !!}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($borrowRequest->isPending())
                                            <button onclick="openApproveModal({{ $borrowRequest->id }})" 
                                                    class="text-emerald-400 hover:text-emerald-300 transition" title="Approve">
                                                <i class="ti ti-check"></i>
                                            </button>
                                            <button onclick="openRejectModal({{ $borrowRequest->id }})" 
                                                    class="text-red-400 hover:text-red-300 transition" title="Reject">
                                                <i class="ti ti-x"></i>
                                            </button>
                                        @endif
                                        <button onclick="openViewModal({{ $borrowRequest->id }})" 
                                                class="text-purple-400 hover:text-purple-300 transition" title="View Details">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-6">
            {{ $requests->withQueryString()->links() }}
        </div>
    @else
        <div class="bg-slate-900 border border-slate-700 rounded-xl p-12 text-center">
            <i class="ti ti-inbox text-6xl text-slate-600 mb-4 block"></i>
            <h3 class="text-xl font-semibold text-white/60 mb-2">No Borrow Requests</h3>
            <p class="text-slate-500">No borrow requests found.</p>
        </div>
    @endif

</div>

<!-- Approve Modal -->
<div id="approveModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-white mb-4">✅ Approve Request</h3>
        <p class="text-slate-400 mb-4">Are you sure you want to approve this borrow request?</p>
        <form id="approveForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm text-slate-400 mb-2">Admin Notes (Optional)</label>
                <textarea name="admin_notes" rows="3" class="search-bar" placeholder="Add any notes..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-library flex-1 justify-center bg-emerald-600 hover:bg-emerald-700">
                    <i class="ti ti-check"></i> Approve
                </button>
                <button type="button" onclick="closeModals()" class="bg-slate-800 text-slate-400 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-white mb-4">❌ Reject Request</h3>
        <p class="text-slate-400 mb-4">Are you sure you want to reject this borrow request?</p>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm text-slate-400 mb-2">Reason for Rejection <span class="text-red-400">*</span></label>
                <textarea name="admin_notes" rows="3" class="search-bar" placeholder="Why is this request being rejected?" required></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-library flex-1 justify-center bg-red-600 hover:bg-red-700">
                    <i class="ti ti-x"></i> Reject
                </button>
                <button type="button" onclick="closeModals()" class="bg-slate-800 text-slate-400 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Details Modal -->
<div id="viewModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6 max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-white">📋 Request Details</h3>
            <button type="button" onclick="closeModals()" class="text-slate-400 hover:text-white transition">
                <i class="ti ti-x text-xl"></i>
            </button>
        </div>
        <div id="viewModalContent" class="text-sm">
            <div class="text-center py-8 text-slate-500">
                <i class="ti ti-loader-2 animate-spin text-2xl block mb-2"></i>
                Loading…
            </div>
        </div>
    </div>
</div>

<!-- Hidden data store for details -->
<script id="requests-data" type="application/json">
    {!! json_encode($requests->mapWithKeys(fn($r) => [$r->id => [
        'id'            => $r->id,
        'book_title'    => $r->book->title ?? 'Deleted book',
        'book_author'   => $r->book->author ?? 'Unknown',
        'book_cover'    => $r->book->cover_image ?? null,
        'book_shelf'    => $r->book->shelf_number ?? null,
        'user_name'     => $r->user->full_name ?? $r->user->name ?? 'Unknown',
        'user_email'    => $r->user->email ?? '',
        'duration_days' => $r->duration_days,
        'reason'        => $r->reason,
        'status'        => $r->status,
        'admin_notes'   => $r->admin_notes,
        'requested_at'  => $r->requested_at ? $r->requested_at->format('M d, Y h:i A') : null,
        'approved_at'   => $r->approved_at ? $r->approved_at->format('M d, Y h:i A') : null,
        'rejected_at'   => $r->rejected_at ? $r->rejected_at->format('M d, Y h:i A') : null,
    ]])) !!}
</script>

<script>
const REQUEST_DATA = JSON.parse(document.getElementById('requests-data').textContent);

function openApproveModal(id) {
    const url = '{{ route("librarian.borrow-requests.approve", ["id" => "__ID__"]) }}';
    document.getElementById('approveForm').action = url.replace('__ID__', id);
    document.getElementById('approveModal').classList.remove('hidden');
    document.getElementById('approveModal').style.display = 'flex';
}

function openRejectModal(id) {
    const url = '{{ route("librarian.borrow-requests.reject", ["id" => "__ID__"]) }}';
    document.getElementById('rejectForm').action = url.replace('__ID__', id);
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectModal').style.display = 'flex';
}

function openViewModal(id) {
    const d = REQUEST_DATA[id];
    if (!d) return;

    const statusColors = {
        pending:  { bg: 'rgba(245,158,11,0.15)', color: '#fbbf24', label: '⏳ Pending' },
        approved: { bg: 'rgba(16,185,129,0.15)', color: '#34d399', label: '✅ Approved' },
        rejected: { bg: 'rgba(239,68,68,0.15)',  color: '#f87171', label: '❌ Rejected' },
        cancelled:{ bg: 'rgba(107,114,128,0.15)',color: '#9ca3af', label: '🚫 Cancelled' },
    };
    const s = statusColors[d.status] || statusColors.pending;

    const coverHtml = d.book_cover
        ? `<img src="{{ url('media') }}/${d.book_cover}" alt="" class="w-16 h-20 object-cover rounded-lg border border-slate-700">`
        : `<div class="w-16 h-20 rounded-lg border border-slate-700 flex items-center justify-center bg-slate-800">
               <i class="ti ti-book text-purple-400 text-2xl"></i>
           </div>`;

    const timeline = [];
    if (d.requested_at) timeline.push(`<p class="text-slate-400 text-xs"><strong class="text-slate-300">Requested:</strong> ${d.requested_at}</p>`);
    if (d.approved_at)  timeline.push(`<p class="text-emerald-400 text-xs"><strong class="text-emerald-300">Approved:</strong> ${d.approved_at}</p>`);
    if (d.rejected_at)  timeline.push(`<p class="text-red-400 text-xs"><strong class="text-red-300">Rejected:</strong> ${d.rejected_at}</p>`);

    document.getElementById('viewModalContent').innerHTML = `
        <div class="flex gap-4 mb-4 pb-4 border-b border-slate-700">
            ${coverHtml}
            <div class="flex-1 min-w-0">
                <h4 class="font-bold text-white text-base truncate">${escapeHtml(d.book_title)}</h4>
                <p class="text-slate-400 text-xs">by ${escapeHtml(d.book_author)}</p>
                ${d.book_shelf ? `<p class="text-slate-500 text-xs mt-1"><i class="ti ti-map-pin"></i> ${escapeHtml(d.book_shelf)}</p>` : ''}
                <span class="inline-block mt-2 px-2.5 py-1 rounded-full text-xs font-semibold" style="background:${s.bg}; color:${s.color};">${s.label}</span>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between py-1.5 border-b border-slate-800">
                <span class="text-slate-400">Requested by</span>
                <span class="text-slate-200 font-medium text-right">${escapeHtml(d.user_name)}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-800">
                <span class="text-slate-400">Email</span>
                <span class="text-slate-200 font-medium text-right">${escapeHtml(d.user_email)}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-800">
                <span class="text-slate-400">Duration</span>
                <span class="text-slate-200 font-medium">${d.duration_days} days</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-800">
                <span class="text-slate-400">Reason</span>
                <span class="text-slate-200 font-medium text-right max-w-[60%]">${escapeHtml(d.reason)}</span>
            </div>
            ${d.admin_notes ? `
                <div class="flex justify-between py-1.5 border-b border-slate-800">
                    <span class="text-slate-400">Admin notes</span>
                    <span class="text-slate-200 font-medium text-right max-w-[60%]">${escapeHtml(d.admin_notes)}</span>
                </div>
            ` : ''}
        </div>

        <div class="bg-slate-800/50 rounded-lg p-3 space-y-1">
            ${timeline.join('')}
        </div>
    `;

    document.getElementById('viewModal').classList.remove('hidden');
    document.getElementById('viewModal').style.display = 'flex';
}

function closeModals() {
    ['approveModal', 'rejectModal', 'viewModal'].forEach(id => {
        const m = document.getElementById(id);
        if (m) {
            m.style.display = 'none';
            m.classList.add('hidden');
        }
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

// Close modals on background click + Escape
document.querySelectorAll('.fixed.inset-0').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) closeModals();
    });
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModals();
});
</script>

@endsection