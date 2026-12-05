@extends('layouts.app')

@section('title', 'My Borrowings')

@section('content')
<style>
    :root {
        --warm-bg: #f8f8f7;
        --warm-card: #FFFDFA;
        --warm-border: #EDE5D9;
        --warm-text: #34271F;
        --warm-text-soft: #927D6D;
        --warm-terra: #A94319;
        --warm-orange: #D9571B;
        --warm-green: #287443;
        --warm-red: #DC2626;
        --warm-amber: #D97706;
    }

    .table-card { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
    .table-header { padding: 16px 24px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
    .table-row { display: grid; grid-template-columns: 3fr 1.5fr 2fr 1.5fr 1fr 1.8fr; gap: 16px; align-items: center; padding: 16px 24px; border-bottom: 1px solid #f3f4f6; transition: background 0.2s; }
    .table-row:hover { background: #f9fafb; }
    .table-row:last-child { border-bottom: none; }
    
    .col-header { font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; }
    
    .book-info { display: flex; align-items: center; gap: 16px; }
    .book-cover { width: 40px; height: 56px; border-radius: 4px; object-fit: cover; box-shadow: 0 1px 3px rgba(0,0,0,0.2); background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af; }
    
    .status-badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
    .status-green { background: #d1fae5; color: #065f46; }
    .status-orange { background: #fef3c7; color: #92400e; }
    .status-red { background: #fee2e2; color: #991b1b; }

    .action-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 500; text-decoration: none; cursor: pointer; transition: all 0.2s; border: 1px solid transparent; white-space: nowrap; }
    .btn-details { background: #f3f4f6; color: #4b5563; }
    .btn-details:hover { background: #e5e7eb; color: #111827; }
    .btn-return { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
    .btn-return:hover { background: #fee2e2; }

    /* Message drawer styling */
    .msg-card { padding: 16px; border-bottom: 1px solid #f3f4f6; transition: background 0.2s; }
    .msg-card:hover { background: #f9fafb; }
    .msg-card.unread { background: #f5f3ff; border-left: 3px solid #8b5cf6; }
    .msg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px; }
    .msg-title { font-size: 0.85rem; font-weight: 600; color: #1f2937; }
    .msg-meta { font-size: 0.7rem; color: #6b7280; margin-top: 2px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .msg-meta span { display: inline-flex; align-items: center; gap: 3px; }
    .msg-body { font-size: 0.8rem; color: #4b5563; line-height: 1.4; margin-top: 6px; }

    /* Modal specific */
    .modal-modal { background: var(--warm-card); border: 1px solid var(--warm-border); border-radius: 16px; max-width: 580px; width: 100%; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.2); animation: modalPop 0.18s ease-out; }
    @keyframes modalPop { from { opacity: 0; transform: scale(0.96); } to { opacity: 1; transform: scale(1); } }
    .modal-header { background: linear-gradient(120deg, var(--warm-terra), var(--warm-orange)); color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; }
    .modal-body { padding: 20px; }

    @media (max-width: 1024px) {
        .table-row { grid-template-columns: 1fr; gap: 12px; padding: 16px; }
        .col-header { display: none; }
        .mobile-label { display: block; font-size: 0.75rem; color: #6b7280; margin-bottom: 4px; }
    }
    @media (min-width: 1025px) {
        .mobile-label { display: none; }
    }
</style>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header & Messages Button --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My Borrowings</h1>
                <p class="text-sm text-gray-500 mt-1">Manage your borrowed books and due dates</p>
            </div>
            
            <button onclick="document.getElementById('messagesDrawer').classList.remove('translate-x-full'); document.getElementById('drawerOverlay').classList.remove('hidden');" 
                    class="relative inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                <i class="ti ti-message-circle text-lg text-indigo-600"></i>
                Messages
                @if($unreadMessageCount > 0)
                    <span class="absolute -top-2 -right-2 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm">
                        {{ $unreadMessageCount }}
                    </span>
                @endif
            </button>
        </div>

        {{-- Filter Bar (Matching screenshot) --}}
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end border border-gray-200">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Search</label>
                <input type="text" placeholder="Search books..." class="w-64 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                <select class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2 w-32">
                    <option>All Status</option>
                    <option>Borrowed</option>
                    <option>Overdue</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Institution</label>
                <select class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2 w-48">
                    <option>All Institutions</option>
                    @foreach($institutions as $inst)
                        <option>{{ $inst->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-md text-sm font-medium hover:bg-purple-700 transition">
                    <i class="ti ti-search"></i> Filter
                </button>
                <button class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-600 rounded-md text-sm font-medium hover:bg-gray-200 transition">
                    <i class="ti ti-x"></i> Clear
                </button>
            </div>
        </div>

        {{-- The List --}}
        <div class="table-card">
            {{-- Desktop Headers --}}
            <div class="table-row bg-gray-50 border-b border-gray-200 hidden lg:grid">
                <div class="col-header">Book</div>
                <div class="col-header">Author</div>
                <div class="col-header">Institution</div>
                <div class="col-header">Time Remaining</div>
                <div class="col-header">Status</div>
                <div class="col-header text-right">Actions</div>
            </div>

            {{-- Rows --}}
            @forelse($borrowings as $borrowing)
                @php
                    $isOverdue = $borrowing->isOverdue();
                    $isReturned = $borrowing->status === 'returned';
                    $daysLeft = (int) now()->diffInDays($borrowing->due_date, false);
                    
                    if ($isReturned) {
                        $statusClass = 'status-green';
                        $statusText = 'Returned';
                        $timeText = '—';
                    } elseif ($isOverdue) {
                        $statusClass = 'status-red';
                        $statusText = 'Overdue';
                        $timeText = abs($daysLeft) . ' days late';
                    } else {
                        $statusClass = $daysLeft <= 7 ? 'status-orange' : 'status-green';
                        $statusText = 'Active';
                        $timeText = $daysLeft . ' days left';
                    }
                @endphp

                <div class="table-row">
                    {{-- Book --}}
                    <div class="book-info">
                        @if($borrowing->book?->cover_image)
                            <img src="{{ url('media/' . $borrowing->book->cover_image) }}" class="book-cover" alt="">
                        @else
                            <div class="book-cover"><i class="ti ti-book"></i></div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">{{ $borrowing->book?->title ?? '(deleted)' }}</p>
                            <p class="text-xs text-gray-500">ID: #{{ $borrowing->book_id }}</p>
                        </div>
                    </div>

                    {{-- Author --}}
                    <div>
                        <span class="mobile-label">Author</span>
                        <p class="text-sm text-gray-600">{{ $borrowing->book?->author ?? 'Unknown' }}</p>
                    </div>

                    {{-- Institution --}}
                    <div>
                        <span class="mobile-label">Institution</span>
                        <p class="text-sm text-gray-600 truncate">{{ $borrowing->book?->institution?->name ?? 'Unknown' }}</p>
                    </div>

                    {{-- Time Remaining --}}
                    <div>
                        <span class="mobile-label">Time Remaining</span>
                        <p class="text-sm font-medium {{ $isOverdue ? 'text-red-600' : ($daysLeft <= 7 ? 'text-orange-500' : 'text-emerald-600') }}">
                            {{ $timeText }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">Due: {{ $borrowing->due_date->format('M d, Y') }}</p>
                    </div>

                    {{-- Status --}}
                    <div>
                        <span class="mobile-label">Status</span>
                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                    </div>

                    {{-- Actions --}}
                    <div class="flex lg:justify-end gap-2">
                        <button onclick='openDetails({{ $borrowing->id }}, @json($borrowing->toArray()), @json($borrowing->book?->institution?->toArray()), @json($borrowing->book?->toArray()))'
                                class="action-btn btn-details">
                            <i class="ti ti-eye"></i> Details
                        </button>
                        
                        @if($borrowing->status === 'borrowed')
                            <form method="POST" action="{{ route('my.borrowings.request-return', $borrowing->id) }}" onsubmit="return confirm('Request return? The librarian will confirm when received.')">
                                @csrf
                                <button type="submit" class="action-btn btn-return">
                                    <i class="ti ti-arrow-back-up"></i> Return
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <i class="ti ti-book-off text-4xl text-gray-300 mb-3 block"></i>
                    <p class="text-gray-500 font-medium">No active borrowings</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $borrowings->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- MESSAGES DRAWER (Slide out) --}}
<div id="drawerOverlay" onclick="closeDrawer()" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden transition-opacity"></div>
<div id="messagesDrawer" class="fixed top-0 right-0 h-full w-96 max-w-full bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 flex flex-col">
    <div class="p-4 border-b flex justify-between items-center bg-gray-50">
        <h3 class="font-bold text-gray-800 flex items-center gap-2">
            <i class="ti ti-message-circle text-indigo-600"></i> Messages
            @if($unreadMessageCount > 0)
                <span class="bg-red-100 text-red-600 text-xs py-0.5 px-2 rounded-full">{{ $unreadMessageCount }} new</span>
            @endif
        </h3>
        
        <div class="flex items-center gap-3">
            @if($unreadMessageCount > 0)
                <form method="POST" action="{{ route('my.borrowings.mark-messages-read') }}">
                    @csrf
                    <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">
                        Mark all read
                    </button>
                </form>
            @endif
            <button onclick="closeDrawer()" class="text-gray-400 hover:text-gray-700"><i class="ti ti-x text-xl"></i></button>
        </div>
    </div>
    
    <div class="flex-1 overflow-y-auto">
        @forelse($messages as $msg)
            <div class="msg-card {{ !$msg->is_read ? 'unread' : '' }}">
                <div class="msg-header">
                    <span class="msg-title">{{ $msg->title }}</span>
                    <span class="text-[10px] text-gray-500 whitespace-nowrap">{{ $msg->created_at->diffForHumans() }}</span>
                </div>
                
                {{-- Institution & Librarian meta --}}
                <div class="msg-meta">
                    <span class="text-indigo-600 font-medium"><i class="ti ti-building"></i> {{ $msg->institution_name }}</span>
                    <span>•</span>
                    <span><i class="ti ti-user"></i> {{ $msg->sender_name }} ({{ $msg->sender_role }})</span>
                </div>

                <p class="msg-body">{{ $msg->message }}</p>
            </div>
        @empty
            <div class="p-8 text-center text-gray-500">
                <i class="ti ti-inbox text-4xl mb-2 block opacity-50"></i>
                <p class="text-sm">No messages yet</p>
            </div>
        @endforelse
    </div>
</div>

{{-- DETAILS MODAL (Restored rich layout) --}}
<div id="detailsModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="modal-modal" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 style="font-size:1rem;font-weight:700;margin:0;display:flex;align-items:center;gap:8px;">
                <i class="ti ti-info-circle"></i> Borrow Details
            </h3>
            <button onclick="document.getElementById('detailsModal').classList.add('hidden'); document.getElementById('detailsModal').classList.remove('flex');" style="color:#fff;background:none;border:none;cursor:pointer;font-size:1.3rem;">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <div class="modal-body" id="detailsContent"></div>
    </div>
</div>

<script>
function closeDrawer() {
    document.getElementById('messagesDrawer').classList.add('translate-x-full');
    document.getElementById('drawerOverlay').classList.add('hidden');
}

function openDetails(borrowingId, borrowing, institution, book) {
    if (!borrowing) return;

    const cover = book?.cover_image
        ? `<img src="/media/${book.cover_image}" style="width:80px;height:112px;border-radius:8px;object-fit:cover;border:1px solid var(--warm-border);">`
        : `<div style="width:80px;height:112px;background:#F5EEE5;border-radius:8px;display:flex;align-items:center;justify-content:center;border:1px solid var(--warm-border);"><i class="ti ti-book" style="font-size:2rem;color:#B94E22;"></i></div>`;

    const borrowedAt = borrowing.borrowed_at ? new Date(borrowing.borrowed_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';
    const dueAt = borrowing.due_date ? new Date(borrowing.due_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';

    let daysHtml = '';
    if (borrowing.status === 'returned') {
        daysHtml = '<span style="color: var(--warm-green); font-weight: 800;">✓ Returned</span>';
    } else {
        const daysLeft = Math.round((new Date(borrowing.due_date) - new Date()) / (1000 * 60 * 60 * 24));
        if (daysLeft < 0) {
            daysHtml = `<span style="color: var(--warm-red); font-weight: 800;">Overdue by ${Math.abs(daysLeft)} day${Math.abs(daysLeft) === 1 ? '' : 's'}</span>`;
        } else {
            const color = daysLeft <= 3 ? 'var(--warm-red)' : (daysLeft <= 7 ? 'var(--warm-amber)' : 'var(--warm-green)');
            daysHtml = `<span style="color: ${color}; font-weight: 800;">${daysLeft} day${daysLeft === 1 ? '' : 's'} left</span>`;
        }
    }

    const totalDuration = borrowing.borrowed_at && borrowing.due_date
        ? Math.round((new Date(borrowing.due_date) - new Date(borrowing.borrowed_at)) / (1000 * 60 * 60 * 24))
        : '—';

    document.getElementById('detailsContent').innerHTML = `
        <div style="display:flex;gap:20px;margin-bottom:20px;">
            ${cover}
            <div style="min-width:0;flex:1;">
                <h4 style="font-weight:800;font-size:1.15rem;color:var(--warm-text);margin:0;">${esc(book?.title || 'Unknown')}</h4>
                <p style="font-size:.85rem;color:var(--warm-text-soft);margin-top:6px;">by ${esc(book?.author || 'Unknown')}</p>
                ${book?.shelf_number ? `<p style="font-size:.75rem;color:var(--warm-text-soft);margin-top:6px;"><i class="ti ti-map-pin"></i> ${esc(book.shelf_number)}</p>` : ''}
                <p style="font-size:.75rem;color:var(--warm-text-soft);margin-top:6px;"><i class="ti ti-building"></i> ${esc(institution?.name || 'Unknown')}</p>
            </div>
        </div>

        <div style="background:#F8F3EC;border-radius:10px;padding:14px;margin-bottom:16px;text-align:center;">
            <p style="font-size:.7rem;text-transform:uppercase;letter-spacing:.05em;color:var(--warm-text-soft);font-weight:700;margin-bottom:6px;">Time Remaining</p>
            <p style="margin:0;font-size:1.2rem;">${daysHtml}</p>
        </div>

        <div style="font-size:.85rem;">
            <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0ede8;">
                <span style="color:var(--warm-text-soft);">Borrowed on</span>
                <strong style="color:var(--warm-text);">${borrowedAt}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0ede8;">
                <span style="color:var(--warm-text-soft);">Due date</span>
                <strong style="color:var(--warm-text);">${dueAt}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0ede8;">
                <span style="color:var(--warm-text-soft);">Loan duration</span>
                <strong style="color:var(--warm-text);">${totalDuration} days</strong>
            </div>
            <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0ede8;">
                <span style="color:var(--warm-text-soft);">Status</span>
                <strong style="color:var(--warm-text);text-transform:capitalize;">${esc(borrowing.status)}</strong>
            </div>
            ${borrowing.notes ? `<div style="padding:10px 0;"><p style="color:var(--warm-text-soft);margin-bottom:4px;">Notes from librarian</p><p style="color:var(--warm-text);font-size:.8rem;margin:0;">${esc(borrowing.notes)}</p></div>` : ''}
        </div>
    `;

    document.getElementById('detailsModal').classList.remove('hidden');
    document.getElementById('detailsModal').classList.add('flex');
}

function esc(t) { const d = document.createElement('div'); d.textContent = t ?? ''; return d.innerHTML; }

document.getElementById('detailsModal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
        this.classList.remove('flex');
    }
});
</script>
@endsection