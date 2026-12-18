@extends('layouts.librarian')

@section('title', 'Borrow Requests')
@section('page-title', 'Borrow Requests')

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
    --warm-orange-lt: #E27A3F;
    --warm-green-bg: #E3F1E5;
    --warm-green-border: #B9DCC0;
    --warm-green-text: #287443;
    --warm-red-bg: #FBE5E5;
    --warm-red-border: #F2C2C2;
    --warm-red-text: #DC2626;
}

.br-page { background: var(--warm-bg); min-height: 100vh; padding: 1.5rem; border-radius: 1.5rem; }
.br-card { background: var(--warm-card); border: 1px solid var(--warm-border); border-radius: 14px; box-shadow: 0 4px 14px rgba(67,44,28,.04); }
.br-input { background: #faf8f5; border: 1px solid #e2e0db; border-radius: 10px; padding: 10px 14px; color: var(--warm-text); font-size: .875rem; transition: all .2s; width: 100%; outline: none; }
.br-input:focus { border-color: var(--warm-orange); box-shadow: 0 0 0 3px rgba(217,87,27,.1); background: #fff; }

.br-stat { background: var(--warm-card); border: 1px solid var(--warm-border); border-radius: 12px; padding: 16px 20px; border-left: 4px solid var(--warm-orange); box-shadow: 0 1px 3px rgba(0,0,0,.03); transition: all .2s; }
.br-stat:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.06); }
.br-stat .num { font-size: 1.6rem; font-weight: 800; color: var(--warm-text); line-height: 1.1; }
.br-stat .lbl { font-size: .7rem; color: var(--warm-text-soft); margin-top: 4px; text-transform: uppercase; letter-spacing: .05em; font-weight: 600; }

.br-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 9px; font-weight: 600; font-size: .8rem; border: 1px solid transparent; cursor: pointer; transition: all .2s; text-decoration: none; white-space: nowrap; }
.br-btn-primary { background: var(--warm-orange); color: #fff; border-color: var(--warm-orange); }
.br-btn-primary:hover { background: var(--warm-terra); border-color: var(--warm-terra); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(217,87,27,.3); }
.br-btn-success { background: var(--warm-green-text); color: #fff; border-color: var(--warm-green-text); }
.br-btn-success:hover { background: #1f5a33; transform: translateY(-1px); }
.br-btn-danger { background: #fff; color: var(--warm-red-text); border-color: var(--warm-red-border); }
.br-btn-danger:hover { background: var(--warm-red-bg); }
.br-btn-outline { background: #fff; color: var(--warm-terra); border-color: #E8DCCE; }
.br-btn-outline:hover { background: #F5E9DD; border-color: var(--warm-orange-lt); }
.br-btn-ghost { background: transparent; color: var(--warm-text-soft); border: 1px solid transparent; padding: 6px 10px; }
.br-btn-ghost:hover { background: #F5EEE5; color: var(--warm-terra); }

.br-table { width: 100%; font-size: .875rem; border-collapse: collapse; }
.br-table thead th { background: #F8F3EC; color: var(--warm-text-soft); font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; text-align: left; padding: 12px 16px; border-bottom: 1px solid var(--warm-border); }
.br-table thead th a { color: inherit; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
.br-table thead th a:hover { color: var(--warm-terra); }
.br-table tbody td { padding: 14px 16px; border-bottom: 1px solid #f0ede8; color: var(--warm-text); vertical-align: middle; }
.br-table tbody tr:hover { background: #FBF6EF; }
.br-table tbody tr.bulk-checked { background: #F5E9DD; }

.br-cover { width: 40px; height: 56px; border-radius: 6px; background: #F5EEE5; border: 1px solid var(--warm-border); overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.br-cover img { width: 100%; height: 100%; object-fit: cover; }
.br-avatar { width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: .8rem; flex-shrink: 0; background: linear-gradient(135deg, var(--warm-orange), var(--warm-terra)); }

.br-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px; font-size: .7rem; font-weight: 600; }
.br-pill-days { background: #F8F3EC; color: var(--warm-terra); border: 1px solid var(--warm-border); }
.br-pill-warn { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; font-size: .65rem; }

.br-dropdown { position: absolute; right: 0; top: calc(100% + 6px); min-width: 180px; background: var(--warm-card); border: 1px solid var(--warm-border); border-radius: 10px; box-shadow: 0 12px 40px rgba(0,0,0,.1); z-index: 50; display: none; overflow: hidden; }
.br-dropdown.open { display: block; }
.br-dropdown a, .br-dropdown button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 14px; color: var(--warm-text); font-size: .8rem; text-align: left; border: none; background: none; cursor: pointer; text-decoration: none; transition: background .15s; }
.br-dropdown a:hover, .br-dropdown button:hover { background: #F5EEE5; }
.br-dropdown .danger { color: var(--warm-red-text); }

.br-modal-bg { position: fixed; inset: 0; background: rgba(52,39,31,.6); display: none; align-items: center; justify-content: center; z-index: 100; padding: 1rem; overflow-y: auto; }
.br-modal-bg.open { display: flex; }
.br-modal { background: var(--warm-card); border: 1px solid var(--warm-border); border-radius: 16px; max-width: 520px; width: 100%; margin: 2rem 0; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.2); animation: brPop .18s ease-out; }
@keyframes brPop { from { opacity: 0; transform: scale(.96); } to { opacity: 1; transform: scale(1); } }
.br-modal-header { background: linear-gradient(120deg, var(--warm-terra), var(--warm-orange)); color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; }
.br-modal-header h3 { font-size: 1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; }
.br-modal-body { padding: 20px; }
.br-modal-footer { padding: 16px 20px; display: flex; gap: 10px; border-top: 1px solid var(--warm-border); background: #FBF6EF; }

.br-bulkbar { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(200%); background: var(--warm-text); color: #fff; padding: 14px 24px; border-radius: 14px; box-shadow: 0 12px 40px rgba(0,0,0,.25); display: flex; align-items: center; gap: 16px; z-index: 90; transition: transform .3s ease; }
.br-bulkbar.show { transform: translateX(-50%) translateY(0); }

.pagination { display: flex; gap: 4px; justify-content: center; margin-top: 20px; }
.pagination span, .pagination a { padding: 6px 12px; border-radius: 8px; border: 1px solid var(--warm-border); background: var(--warm-card); color: var(--warm-text); text-decoration: none; font-size: .8rem; font-weight: 500; }
.pagination a:hover { border-color: var(--warm-orange-lt); background: #FBF6EF; color: var(--warm-terra); }
.pagination .active span { background: var(--warm-orange); border-color: var(--warm-orange); color: #fff; font-weight: 700; }
</style>

<div class="br-page">

    {{-- STATS --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
        <div class="br-stat" style="border-left-color:#5B21B6;"><p class="num">{{ $stats['total'] }}</p><p class="lbl">Total</p></div>
        <div class="br-stat" style="border-left-color:#D97706;"><p class="num" style="color:#D97706;">{{ $stats['pending'] }}</p><p class="lbl">Pending</p></div>
        <div class="br-stat" style="border-left-color:#287443;"><p class="num" style="color:#287443;">{{ $stats['approved'] }}</p><p class="lbl">Approved</p></div>
        <div class="br-stat" style="border-left-color:#DC2626;"><p class="num" style="color:#DC2626;">{{ $stats['rejected'] }}</p><p class="lbl">Rejected</p></div>
        <div class="br-stat" style="border-left-color:#927D6D;"><p class="num" style="color:#927D6D;">{{ $stats['cancelled'] }}</p><p class="lbl">Cancelled</p></div>
    </div>

    {{-- FILTER BAR --}}
    <div class="br-card p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by book, reader, or email..." class="br-input">
            </div>
            <select name="status" class="br-input" style="width:auto;min-width:150px;">
                <option value="">All Statuses</option>
                <option value="pending"   {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved"  {{ request('status')=='approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected"  {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="br-btn br-btn-primary"><i class="ti ti-filter"></i> Filter</button>
            <a href="{{ route('librarian.borrow-requests.index') }}" class="br-btn br-btn-outline"><i class="ti ti-x"></i> Clear</a>
            <a href="{{ route('librarian.borrow-requests.export', request()->query()) }}" class="br-btn br-btn-outline" style="margin-left:auto;"><i class="ti ti-download"></i> Export CSV</a>
        </form>
    </div>

    {{-- TABLE --}}
    @if($requests->count() > 0)
        <div class="br-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="br-table">
                    <thead>
                        <tr>
                            <th style="width:40px;"><input type="checkbox" id="checkAll" onchange="toggleAll(this)"></th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort'=>'requested_at','dir'=>($sort==='requested_at'&&$dir==='asc')?'desc':'asc']) }}">
                                    Book @if($sort==='requested_at')<i class="ti ti-chevron-{{ $dir==='asc'?'up':'down' }}"></i>@endif
                                </a>
                            </th>
                            <th>Reader</th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort'=>'duration_days','dir'=>($sort==='duration_days'&&$dir==='asc')?'desc':'asc']) }}">
                                    Duration @if($sort==='duration_days')<i class="ti ti-chevron-{{ $dir==='asc'?'up':'down' }}"></i>@endif
                                </a>
                            </th>
                            <th>Requested</th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort'=>'status','dir'=>($sort==='status'&&$dir==='asc')?'desc':'asc']) }}">
                                    Status @if($sort==='status')<i class="ti ti-chevron-{{ $dir==='asc'?'up':'down' }}"></i>@endif
                                </a>
                            </th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $r)
                            <tr id="row-{{ $r->id }}" class="row-check">
                                <td><input type="checkbox" class="row-checkbox" value="{{ $r->id }}" onchange="onRowCheck(this)"></td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="br-cover">
                                            @if($r->book?->cover_image)
                                                <img src="{{ url('media/'.$r->book->cover_image) }}" alt="">
                                            @else
                                                <i class="ti ti-book" style="color:#B94E22;"></i>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold truncate" style="max-width:220px;">{{ $r->book?->title ?? '(deleted book)' }}</p>
                                            <p class="text-xs" style="color:var(--warm-text-soft);">by {{ $r->book?->author ?? 'Unknown' }}</p>
                                            @if($r->isBookBorrowedByOther())
                                                <span class="br-pill br-pill-warn mt-1"><i class="ti ti-alert-triangle"></i> Currently borrowed</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="br-avatar">{{ strtoupper(substr($r->user?->full_name ?? $r->user?->name ?? '?', 0, 1)) }}</div>
                                                                             <div class="min-w-0">
                                            <p class="font-medium truncate" style="max-width:160px;">{{ $r->user?->full_name ?? $r->user?->name ?? 'Unknown' }}</p>
                                            <p class="text-xs" style="color:var(--warm-text-soft);">{{ $r->user?->email }}</p>
                                            @php
                                                $enr = $r->user?->enrollmentRow;
                                                $classLabel = $enr?->class_level
                                                    ?? ($enr ? trim(($enr->year_of_study ? 'Year ' . $enr->year_of_study : '') . ($enr->semester ? ' · Sem ' . $enr->semester : ''), ' ·') : null);
                                            @endphp
                                            @if($classLabel)
                                                <p class="text-xs" style="color:var(--warm-terra);font-weight:600;">
                                                    <i class="ti ti-school" style="font-size:0.7rem;"></i> {{ $classLabel }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="br-pill br-pill-days">{{ $r->duration_days }} days</span></td>
                                <td class="text-xs" style="color:var(--warm-text-soft);" title="{{ $r->requested_at?->format('M d, Y H:i') }}">{{ $r->requested_at?->diffForHumans() }}</td>
                                <td>{!! $r->status_badge !!}</td>
                                <td>
                                    <div class="flex items-center justify-end gap-1 flex-wrap">
                                        @if($r->isPending())
                                            <button class="br-btn br-btn-success" onclick="openApprove({{ $r->id }})"><i class="ti ti-check"></i> Approve</button>
                                            <button class="br-btn br-btn-danger" onclick="openReject({{ $r->id }})"><i class="ti ti-x"></i> Reject</button>
                                        @endif
                                        @if($r->isApproved())
                                            <button class="br-btn br-btn-success" onclick="openFulfill({{ $r->id }})"><i class="ti ti-check-double"></i> Fulfill</button>
                                            <button class="br-btn br-btn-outline" onclick="openExtend({{ $r->id }})"><i class="ti ti-calendar-plus"></i> Extend</button>
                                        @endif
                                        @if(in_array($r->status, ['rejected','cancelled']))
                                            <button class="br-btn br-btn-outline" onclick="openReopen({{ $r->id }})"><i class="ti ti-rotate-clockwise"></i> Reopen</button>
                                        @endif
                                        <button class="br-btn br-btn-ghost" onclick="openView({{ $r->id }})" title="View details"><i class="ti ti-eye"></i></button>
                                        <div class="relative">
                                            <button class="br-btn br-btn-ghost" onclick="toggleDropdown({{ $r->id }}, event)"><i class="ti ti-dots-vertical"></i></button>
                                            <div class="br-dropdown" id="dropdown-{{ $r->id }}">
                                                <button onclick="openMessage({{ $r->id }})"><i class="ti ti-message-circle"></i> Message reader</button>
                                                @if(in_array($r->status, ['pending','approved']))
                                                    <button onclick="openCancel({{ $r->id }})"><i class="ti ti-ban"></i> Cancel request</button>
                                                @endif
                                                @if(in_array($r->status, ['rejected','cancelled']))
                                                    <form method="POST" action="{{ route('librarian.borrow-requests.destroy', $r->id) }}" onsubmit="return confirm('Delete this request?')">
                                                        @csrf @method('DELETE')
                                                        <button class="danger"><i class="ti ti-trash"></i> Delete</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $requests->withQueryString()->links() }}</div>
    @else
        <div class="br-card p-12 text-center">
            <i class="ti ti-inbox" style="font-size:3rem;color:#d6d2cb;"></i>
            <p class="mt-3 font-semibold" style="color:var(--warm-text-soft);">No borrow requests found</p>
            <p class="text-sm" style="color:var(--warm-text-soft);">Try adjusting your filters.</p>
        </div>
    @endif
</div>

{{-- BULK BAR --}}
<div id="bulkBar" class="br-bulkbar">
    <span id="bulkCount">0 selected</span>
    <button class="br-btn br-btn-success" onclick="bulkSubmit('approve')"><i class="ti ti-check"></i> Approve</button>
    <button class="br-btn br-btn-danger" onclick="bulkSubmit('reject')"><i class="ti ti-x"></i> Reject</button>
    <button class="br-btn br-btn-ghost" style="color:#fff;" onclick="clearChecks()"><i class="ti ti-x"></i></button>
</div>

{{-- MODALS --}}
@foreach(['approve'=>'Approve','reject'=>'Reject','extend'=>'Extend','fulfill'=>'Fulfill','cancel'=>'Cancel','reopen'=>'Reopen','message'=>'Message'] as $key => $label)
    <div class="br-modal-bg" id="modal-{{ $key }}">
        <div class="br-modal">
            <div class="br-modal-header">
                <h3>{{ $label }} Request</h3>
                <button onclick="closeAllModals()" style="color:#fff;background:none;border:none;cursor:pointer;"><i class="ti ti-x"></i></button>
            </div>
            <form method="POST" id="form-{{ $key }}">
                @csrf
                <div class="br-modal-body">
                                      @if($key === 'approve')
                        <p style="color:var(--warm-text-soft);font-size:.9rem;">Approve this request? A borrowing record will be created and the book marked as borrowed.</p>
                        <label class="block text-sm font-semibold mt-3 mb-1">Handed over by <span style="color:#DC2626;">*</span></label>
                        <input type="text" name="handed_over_by" class="br-input" required maxlength="120"
                               placeholder="Enter the name of the person who handed over the book"
                               value="{{ old('handed_over_by') }}">
                        <p style="color:var(--warm-text-soft);font-size:.75rem;margin-top:4px;">
                            <i class="ti ti-info-circle"></i> Required. This name will appear on the borrowing record.
                        </p>
                        <label class="block text-sm font-semibold mt-3 mb-1">Admin Notes (optional)</label>
                        <textarea name="admin_notes" rows="3" class="br-input"></textarea>
                    @elseif($key === 'reject')
                        <p style="color:var(--warm-text-soft);font-size:.9rem;">Reject this request? The reader will be notified.</p>
                        <label class="block text-sm font-semibold mt-3 mb-1">Reason <span style="color:#DC2626;">*</span></label>
                        <textarea name="admin_notes" rows="3" class="br-input" required></textarea>
                    @elseif($key === 'extend')
                        <label class="block text-sm font-semibold mb-1">Extra days</label>
                        <select name="extra_days" class="br-input" required>
                            <option value="7">7 days</option><option value="14">14 days</option><option value="21">21 days</option><option value="30">30 days</option>
                        </select>
                        <label class="block text-sm font-semibold mt-3 mb-1">Reason <span style="color:#DC2626;">*</span></label>
                        <textarea name="extension_reason" rows="2" class="br-input" required></textarea>
                    @elseif($key === 'fulfill')
                        <p style="color:var(--warm-text-soft);font-size:.9rem;">Mark this borrowing as returned? The book will become available.</p>
                    @elseif($key === 'cancel')
                        <p style="color:var(--warm-text-soft);font-size:.9rem;">Cancel this request? If the book is currently borrowed, it will be returned.</p>
                        <textarea name="admin_notes" rows="2" class="br-input" placeholder="Reason (optional)"></textarea>
                    @elseif($key === 'reopen')
                        <p style="color:var(--warm-text-soft);font-size:.9rem;">Reopen this request as pending? It will reappear in the pending list.</p>
                    @elseif($key === 'message')
                        <label class="block text-sm font-semibold mb-1">Message <span style="color:#DC2626;">*</span></label>
                        <textarea name="message" rows="4" class="br-input" required placeholder="Write to the reader..."></textarea>
                    @endif
                </div>
                <div class="br-modal-footer">
                    <button type="submit" class="br-btn br-btn-primary" style="flex:1;justify-content:center;">Confirm {{ $label }}</button>
                    <button type="button" onclick="closeAllModals()" class="br-btn br-btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- VIEW MODAL --}}
<div class="br-modal-bg" id="modal-view">
    <div class="br-modal" style="max-width:600px;">
        <div class="br-modal-header">
            <h3><i class="ti ti-info-circle"></i> Request Details</h3>
            <button onclick="closeAllModals()" style="color:#fff;background:none;border:none;cursor:pointer;"><i class="ti ti-x"></i></button>
        </div>
        <div class="br-modal-body" id="viewContent"></div>
    </div>
</div>

@php
    $reqDataJson = $requests->mapWithKeys(function ($r) {
        return [$r->id => [
            'id' => $r->id,
            'book_title' => $r->book?->title ?? '(deleted)',
            'book_author' => $r->book?->author ?? '',
            'book_cover' => $r->book?->cover_image,
            'book_shelf' => $r->book?->shelf_number,
            'user_name' => $r->user?->full_name ?? $r->user?->name ?? 'Unknown',
            'user_email' => $r->user?->email ?? '',
            'duration_days' => $r->duration_days,
            'reason' => $r->reason,
            'status' => $r->status,
            'admin_notes' => $r->admin_notes,
            'extension_reason' => $r->extension_reason,
            'requested_at' => $r->requested_at?->format('M d, Y H:i'),
            'approved_at' => $r->approved_at?->format('M d, Y H:i'),
            'rejected_at' => $r->rejected_at?->format('M d, Y H:i'),
            'extended_at' => $r->extended_at?->format('M d, Y H:i'),
        ]];
    })->toJson();

    $actionsJson = json_encode([
        'approve' => route('librarian.borrow-requests.approve', ['id' => '__ID__']),
        'reject'  => route('librarian.borrow-requests.reject',  ['id' => '__ID__']),
        'extend'  => route('librarian.borrow-requests.extend',  ['id' => '__ID__']),
        'fulfill' => route('librarian.borrow-requests.fulfill', ['id' => '__ID__']),
        'cancel'  => route('librarian.borrow-requests.cancel',  ['id' => '__ID__']),
        'reopen'  => route('librarian.borrow-requests.reopen',  ['id' => '__ID__']),
        'message' => route('librarian.borrow-requests.message', ['id' => '__ID__']),
    ]);
@endphp

<script>
const reqData = {!! $reqDataJson !!};
const actions = {!! $actionsJson !!};



function openModal(key, id) {
    document.getElementById('form-'+key).action = actions[key].replace('__ID__', id);
    document.getElementById('modal-'+key).classList.add('open');
}

const openApprove = id => openModal('approve', id);
const openReject  = id => openModal('reject', id);
const openExtend  = id => openModal('extend', id);
const openFulfill = id => openModal('fulfill', id);
const openCancel  = id => openModal('cancel', id);
const openReopen  = id => openModal('reopen', id);
const openMessage = id => openModal('message', id);

function openView(id) {
    const d = reqData[id]; if (!d) return;
    const cover = d.book_cover ? `<img src="/media/${d.book_cover}" style="width:80px;height:110px;object-fit:cover;border-radius:8px;border:1px solid var(--warm-border);">` : `<div style="width:80px;height:110px;background:#F5EEE5;border-radius:8px;display:flex;align-items:center;justify-content:center;border:1px solid var(--warm-border);"><i class="ti ti-book" style="font-size:2rem;color:#B94E22;"></i></div>`;
    let html = `<div style="display:flex;gap:16px;margin-bottom:16px;">
        ${cover}
        <div><h4 style="font-weight:700;font-size:1rem;">${esc(d.book_title)}</h4>
        <p style="font-size:.8rem;color:var(--warm-text-soft);">by ${esc(d.book_author)}</p>
        ${d.book_shelf ? `<p style="font-size:.75rem;color:var(--warm-text-soft);margin-top:4px;"><i class="ti ti-map-pin"></i> ${esc(d.book_shelf)}</p>` : ''}
        </div></div>
        <div style="font-size:.85rem;">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0ede8;"><span style="color:var(--warm-text-soft);">Reader</span><strong>${esc(d.user_name)}</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0ede8;"><span style="color:var(--warm-text-soft);">Email</span><strong>${esc(d.user_email)}</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0ede8;"><span style="color:var(--warm-text-soft);">Duration</span><strong>${d.duration_days} days</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0ede8;"><span style="color:var(--warm-text-soft);">Status</span><strong style="text-transform:capitalize;">${d.status}</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0ede8;"><span style="color:var(--warm-text-soft);">Reason</span><span style="text-align:right;max-width:60%;">${esc(d.reason)}</span></div>
            ${d.admin_notes ? `<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0ede8;"><span style="color:var(--warm-text-soft);">Admin notes</span><span style="text-align:right;max-width:60%;">${esc(d.admin_notes)}</span></div>` : ''}
        </div>
        <div style="margin-top:12px;background:#F8F3EC;border-radius:8px;padding:10px;font-size:.75rem;color:var(--warm-text-soft);">
            ${d.requested_at ? `<p>Requested: ${d.requested_at}</p>` : ''}
            ${d.approved_at ? `<p style="color:var(--warm-green-text);">Approved: ${d.approved_at}</p>` : ''}
            ${d.rejected_at ? `<p style="color:var(--warm-red-text);">Rejected: ${d.rejected_at}</p>` : ''}
            ${d.extended_at ? `<p style="color:var(--warm-terra);">Extended: ${d.extended_at} — ${esc(d.extension_reason)}</p>` : ''}
        </div>`;
    document.getElementById('viewContent').innerHTML = html;
    document.getElementById('modal-view').classList.add('open');
}

function closeAllModals() { document.querySelectorAll('.br-modal-bg').forEach(m => m.classList.remove('open')); }
function esc(t) { const d = document.createElement('div'); d.textContent = t ?? ''; return d.innerHTML; }

function toggleDropdown(id, e) { e.stopPropagation(); document.querySelectorAll('.br-dropdown').forEach(d => { if (d.id !== 'dropdown-'+id) d.classList.remove('open'); }); document.getElementById('dropdown-'+id).classList.toggle('open'); }
document.addEventListener('click', () => document.querySelectorAll('.br-dropdown').forEach(d => d.classList.remove('open')));
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAllModals(); });
document.querySelectorAll('.br-modal-bg').forEach(m => m.addEventListener('click', e => { if (e.target === m) closeAllModals(); }));

// Bulk selection
function toggleAll(el) {
    document.querySelectorAll('.row-checkbox').forEach(cb => { cb.checked = el.checked; cb.closest('tr').classList.toggle('bulk-checked', el.checked); });
    updateBulkBar();
}
function onRowCheck(el) { el.closest('tr').classList.toggle('bulk-checked', el.checked); updateBulkBar(); }
function updateBulkBar() {
    const n = document.querySelectorAll('.row-checkbox:checked').length;
    document.getElementById('bulkBar').classList.toggle('show', n > 0);
    document.getElementById('bulkCount').textContent = n + ' selected';
}
function clearChecks() { document.querySelectorAll('.row-checkbox').forEach(cb => { cb.checked = false; cb.closest('tr').classList.remove('bulk-checked'); }); document.getElementById('checkAll').checked = false; updateBulkBar(); }
function bulkSubmit(action) {
    const ids = [...document.querySelectorAll('.row-checkbox:checked')].map(c => c.value);
    if (!ids.length) return;
    if (!confirm(`${action.toUpperCase()} ${ids.length} request(s)?`)) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("librarian.borrow-requests.bulk") }}';
    form.innerHTML = `@csrf<input type="hidden" name="action" value="${action}">${ids.map(id => `<input type="hidden" name="ids[]" value="${id}">`).join('')}`;
    document.body.appendChild(form);
    form.submit();
}
</script>

@endsection