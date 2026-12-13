@extends('layouts.library')

@section('title', 'My Borrowings — ' . $institution->name)

@section('content')

<style>
    /* ══════════════════════════════════════════════════════════════
       Kill the layout's container padding for this page (same pattern
       as institution/notes/index) so the page is full-bleed.
       ══════════════════════════════════════════════════════════════ */
    .content-wrapper > .container {
        max-width: 100% !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
        margin: 0 !important;
    }
    @media (max-width: 768px) {
        .content-wrapper > .container {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    }
    .content-wrapper > .container {
        padding-top: 12px !important;
    }

    .my-borrowings-page {
        width: 100%;
        padding: 0 0 3rem;
        margin: 0;
    }

    /* ══════════ HERO HEADER ══════════ */
    .mb-hero {
        background: linear-gradient(135deg, #e94d10f6 0%, #dd5a13f1 70%, #d35b2cfd 100%);
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(249, 115, 22, 0.25);
        border: 2px solid rgba(255, 255, 255, 0.4);
        margin: 0 0 1.5rem 0;
    }
    .mb-hero::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #FB923C, #FBBF24);
        z-index: 2;
    }
    .mb-hero-content {
        position: relative;
        z-index: 1;
        padding: 1.25rem 2rem 1.25rem;
    }

    /* Back to Library Button */
    .mb-hero-back {
        position: absolute;
        top: 1.25rem;
        left: 2rem;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.9rem;
        background: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        color: #EA580C;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        z-index: 3;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    }
    .mb-hero-back:hover {
        background: #FFF7ED;
        color: #C2410C;
        transform: translateX(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
    }

    .mb-hero-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
        padding-top: 2.2rem; /* Make room for back button */
    }

    .mb-hero-inner { display: flex; flex-direction: column; gap: 0.3rem; }

    .mb-hero-title {
        display: flex; align-items: center; gap: 0.6rem;
    }
    /* Removed the icon styling as requested */
    .mb-hero-title h1 {
        font-size: 1.7rem;
        font-weight: 800;
        color: #ffffff !important;
        font-family: 'Playfair Display', serif;
        text-shadow: 0 2px 20px rgba(0, 0, 0, 0.15);
        margin: 0;
        letter-spacing: -0.01em;
        line-height: 1.15;
    }
    .mb-hero-subtitle {
        color: rgba(255, 255, 255, 0.92) !important;
        font-size: 0.9rem;
        margin: 0;
        text-shadow: 0 1px 10px rgba(0, 0, 0, 0.1);
        font-weight: 500;
    }

    /* Messages button in hero */
    .mb-messages-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.6rem 1.15rem;
        background: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        color: #EA580C;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
        white-space: nowrap;
    }
    .mb-messages-btn:hover {
        background: #FFF7ED;
        color: #C2410C;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    }
    .mb-messages-btn i { font-size: 1rem; }
    .mb-messages-badge {
        position: absolute;
        top: -6px; right: -6px;
        min-width: 20px; height: 20px;
        padding: 0 5px;
        background: #ef4444;
        color: #fff;
        border-radius: 999px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.65rem; font-weight: 800;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.35);
    }

    /* ══════════ STAT CARDS (Plain solid white, no icons, no borders) ══════════ */
    .mb-stats-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }

    .mb-stat {
        background: #ffffff;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.5);
        transition: transform 0.2s ease;
    }
    .mb-stat:hover {
        transform: translateY(-2px);
    }
    .mb-stat-label {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #6b7280;
        font-weight: 700;
        margin: 0;
    }
    .mb-stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #111827;
        line-height: 1.1;
        margin: 0.15rem 0 0 0;
    }
    
    /* Removed the mb-stat-active, overdue, warn, ok classes entirely */

    /* ══════════ FILTERS (Single row) ══════════ */
    .mb-hero-filters {
        position: relative;
        z-index: 1;
        display: flex;
        gap: 0.55rem;
        align-items: center;
    }
    .mb-filter-search { position: relative; flex: 1; min-width: 150px; }
    .mb-filter-search i {
        position: absolute;
        left: 0.95rem; top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 1.05rem;
        pointer-events: none;
    }
    .mb-filter-search input {
        width: 100%;
        padding: 0.65rem 0.95rem 0.65rem 2.65rem;
        background: #ffffff;
        border: 1.5px solid #ffffff;
        border-radius: 10px;
        color: #111827;
        font-size: 0.875rem;
        outline: none;
        transition: all 0.2s ease;
    }
    .mb-filter-search input:focus {
        border-color: #FB923C;
        box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.35);
    }

    .mb-filter-select {
        padding: 0.65rem 2.4rem 0.65rem 0.95rem;
        background-color: #ffffff;
        border: 1.5px solid #ffffff;
        border-radius: 10px;
        color: #111827;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .mb-filter-select:focus {
        border-color: #FB923C;
        box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.35);
    }

    .mb-btn-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.65rem 1.25rem;
        background: #ffffff;
        color: #EA580C;
        border: 1.5px solid #ffffff;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .mb-btn-search:hover {
        background: #FFF7ED;
        color: #C2410C;
        transform: translateY(-1px);
    }

    .mb-btn-clear {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.65rem 1.1rem;
        background: rgba(255, 255, 255, 0.15);
        border: 1.5px solid rgba(255, 255, 255, 0.4);
        border-radius: 10px;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .mb-btn-clear:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    /* ══════════ TABLE ══════════ */
    .mb-table-card {
        background: #ffffff;
        border: 2px solid #e8d9c8;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(80, 50, 20, 0.04), 0 4px 12px rgba(80, 50, 20, 0.03);
    }

    .mb-table-row {
        display: grid;
        grid-template-columns: 3fr 1.4fr 1.4fr 1.5fr 1fr 1.7fr;
        gap: 16px;
        align-items: center;
        padding: 16px 22px;
        border-bottom: 1px solid #f3e8dc;
        transition: background 0.2s;
    }
    .mb-table-row:hover { background: #fdfaf5; }
    .mb-table-row:last-child { border-bottom: none; }

    .mb-table-row.mb-header {
        background: #fdf9f3;
        border-bottom: 2px solid #f0e3d0;
    }

    .mb-col-header {
        font-size: 0.7rem;
        font-weight: 800;
        color: #927D6D;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .mb-book-info { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .mb-book-cover {
        width: 42px; height: 58px;
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        background: #f3f4f6;
        display: flex; align-items: center; justify-content: center;
        color: #9ca3af;
        flex-shrink: 0;
        border: 1px solid #e8d9c8;
    }

    .mb-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .mb-status-green  { background: #d1fae5; color: #065f46; }
    .mb-status-orange { background: #fef3c7; color: #92400e; }
    .mb-status-red    { background: #fee2e2; color: #991b1b; }

    .mb-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .mb-btn-details { background: #f3f4f6; color: #4b5563; }
    .mb-btn-details:hover { background: #e5e7eb; color: #111827; }
    .mb-btn-return  { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
    .mb-btn-return:hover { background: #fee2e2; }

    .mb-empty {
        padding: 4rem 2rem;
        text-align: center;
    }
    .mb-empty-icon {
        width: 4rem; height: 4rem;
        margin: 0 auto 1.25rem;
        border-radius: 50%;
        background: #FFF7ED;
        border: 2px solid #fed7aa;
        display: flex; align-items: center; justify-content: center;
    }
    .mb-empty-icon i { font-size: 1.9rem; color: #EA580C; }

    @media (max-width: 1024px) {
        .mb-table-row {
            grid-template-columns: 1fr;
            gap: 10px;
            padding: 16px;
        }
        .mb-table-row.mb-header { display: none; }
        .mb-mobile-label {
            display: block;
            font-size: 0.7rem;
            color: #927D6D;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 3px;
        }
    }
    @media (min-width: 1025px) {
        .mb-mobile-label { display: none; }
    }

    /* ══════════ MESSAGES DRAWER ══════════ */
    .mb-msg-card { padding: 16px; border-bottom: 1px solid #f3f4f6; transition: background 0.2s; }
    .mb-msg-card:hover { background: #f9fafb; }
    .mb-msg-card.unread { background: #f5f3ff; border-left: 3px solid #8b5cf6; }
    .mb-msg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px; }
    .mb-msg-title { font-size: 0.85rem; font-weight: 700; color: #1f2937; }
    .mb-msg-meta { font-size: 0.7rem; color: #6b7280; margin-top: 2px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .mb-msg-body { font-size: 0.8rem; color: #4b5563; line-height: 1.45; margin-top: 6px; }

    /* ══════════ DETAILS MODAL ══════════ */
    :root {
        --warm-text: #34271F;
        --warm-text-soft: #927D6D;
        --warm-border: #EDE5D9;
        --warm-terra: #A94319;
        --warm-orange: #D9571B;
        --warm-green: #287443;
        --warm-red: #DC2626;
        --warm-amber: #D97706;
    }
    .mb-modal {
        background: #FFFDFA;
        border: 1px solid var(--warm-border);
        border-radius: 16px;
        max-width: 580px;
        width: 100%;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
        animation: mbModalPop 0.18s ease-out;
    }
    @keyframes mbModalPop {
        from { opacity: 0; transform: scale(0.96); }
        to   { opacity: 1; transform: scale(1); }
    }
    .mb-modal-header {
        background: linear-gradient(120deg, var(--warm-terra), var(--warm-orange));
        color: #fff;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .mb-modal-body { padding: 20px; }

    /* ══════════ MOBILE OVERRIDES ══════════ */
    @media (max-width: 640px) {
        .mb-hero-content { padding: 1rem 0.9rem 1rem; }
        
        /* Back Button Mobile Positioning */
        .mb-hero-back { 
            position: static; 
            margin-bottom: 0.75rem; 
            display: inline-flex;
        }
        .mb-hero-top {
            padding-top: 0;
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }
        .mb-hero-title h1 { font-size: 1.4rem; }
        .mb-hero-subtitle { font-size: 0.85rem; }
        
        .mb-messages-btn { align-self: flex-start; }

        /* Force stats on one row (4 cols) with reduced padding/fonts */
        .mb-stats-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 0.35rem;
        }
        .mb-stat {
            padding: 0.4rem 0.3rem;
        }
        .mb-stat-value { font-size: 1rem; }
        .mb-stat-label { font-size: 0.5rem; letter-spacing: 0; }

        /* Force filters on one row */
        .mb-hero-filters {
            flex-wrap: nowrap;
            gap: 0.3rem;
        }
        .mb-filter-search { flex: 1; min-width: 50px; } /* shrinks to fit */
        .mb-filter-search input { 
            padding: 0.45rem 0.4rem 0.45rem 1.5rem; 
            font-size: 0.7rem; 
        }
        .mb-filter-search i { left: 0.4rem; font-size: 0.75rem; }
        
        .mb-filter-select {
            width: auto;
            max-width: 75px;
            height: 2.1rem;
            padding: 0 1rem 0 0.3rem;
            font-size: 0.65rem;
            background-position: right 0.2rem center;
            background-size: 8px;
        }
        
        .mb-btn-search { 
            padding: 0 0.5rem; 
            height: 2.1rem; 
            border-radius: 8px;
            flex-shrink: 0;
        }
        .mb-btn-search span { display: none; } /* Hide text, keep icon */
        .mb-btn-search i { font-size: 0.9rem; }
        
        .mb-btn-clear { display: none; } /* Hide clear on mobile to ensure 1 row */
    }
</style>

<div class="my-borrowings-page">

    {{-- ══════════ HERO ══════════ --}}
    <div class="mb-hero">
        
        <a href="{{ route('institution.public.index', $institution->id) }}" class="mb-hero-back" title="Back to Library">
            <i class="ti ti-arrow-left"></i>
            <span class="back-label">Back to Library</span>
        </a>

        <div class="mb-hero-content">

            <div class="mb-hero-top">
                <div class="mb-hero-inner">
                    <div class="mb-hero-title">
                        <!-- Removed the tabler icon here -->
                        <h1>My Borrowings</h1>
                    </div>
                    <p class="mb-hero-subtitle">
                        Books you have borrowed from {{ $institution->name }}
                    </p>
                </div>

                <button type="button" onclick="openMessagesDrawer()" class="mb-messages-btn">
                    <i class="ti ti-message-circle"></i>
                    <span>Messages</span>
                    @if($unreadMessageCount > 0)
                        <span class="mb-messages-badge">{{ $unreadMessageCount }}</span>
                    @endif
                </button>
            </div>

            {{-- Stats (Plain solid white, no icons, no colored borders) --}}
            <div class="mb-stats-grid">
                <div class="mb-stat">
                    <p class="mb-stat-label">Active</p>
                    <p class="mb-stat-value">{{ $activeCount }}</p>
                </div>
                <div class="mb-stat">
                    <p class="mb-stat-label">Overdue</p>
                    <p class="mb-stat-value">{{ $overdueCount }}</p>
                </div>
                <div class="mb-stat">
                    <p class="mb-stat-label">Due this week</p>
                    <p class="mb-stat-value">{{ $dueThisWeek }}</p>
                </div>
                <div class="mb-stat">
                    <p class="mb-stat-label">Returned</p>
                    <p class="mb-stat-value">{{ $returnedCount }}</p>
                </div>
            </div>

            {{-- Filters --}}
            <form method="GET" action="{{ route('institution.my-borrowings') }}" class="mb-hero-filters">
                <div class="mb-filter-search">
                    <i class="ti ti-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search books by title or author...">
                </div>

                <select name="status" class="mb-filter-select" title="Filter by Status">
                    <option value="">All Status</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="overdue"  {{ request('status') === 'overdue'  ? 'selected' : '' }}>Overdue</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Returned</option>
                </select>

                <button type="submit" class="mb-btn-search">
                    <i class="ti ti-search"></i>
                    <span>Search</span>
                </button>

                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('institution.my-borrowings') }}" class="mb-btn-clear" title="Clear Filters">
                        <i class="ti ti-x"></i>
                        <span>Clear</span>
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- ══════════ TABLE ══════════ --}}
    <div class="mb-table-card">

        {{-- Desktop header --}}
        <div class="mb-table-row mb-header">
            <div class="mb-col-header">Book</div>
            <div class="mb-col-header">Author</div>
            <div class="mb-col-header">Shelf</div>
            <div class="mb-col-header">Time Remaining</div>
            <div class="mb-col-header">Status</div>
            <div class="mb-col-header" style="text-align:right;">Actions</div>
        </div>

        {{-- Rows --}}
        @forelse($borrowings as $borrowing)
            @php
                $isOverdue  = $borrowing->isOverdue();
                $isReturned = $borrowing->status === 'returned';
                $daysLeft   = (int) now()->diffInDays($borrowing->due_date, false);

                if ($isReturned) {
                    $statusClass = 'mb-status-green';
                    $statusText  = 'Returned';
                    $timeText    = '—';
                } elseif ($isOverdue) {
                    $statusClass = 'mb-status-red';
                    $statusText  = 'Overdue';
                    $timeText    = abs($daysLeft) . ' days late';
                } else {
                    $statusClass = $daysLeft <= 7 ? 'mb-status-orange' : 'mb-status-green';
                    $statusText  = 'Active';
                    $timeText    = $daysLeft . ' days left';
                }
            @endphp

            <div class="mb-table-row">
                {{-- Book --}}
                <div class="mb-book-info">
                    @if($borrowing->book?->cover_image)
                        <img src="{{ url('media/' . $borrowing->book->cover_image) }}" class="mb-book-cover" alt="">
                    @else
                        <div class="mb-book-cover"><i class="ti ti-book"></i></div>
                    @endif
                    <div style="min-width:0;">
                        <p style="font-weight:700;color:#111827;font-size:0.88rem;margin:0;line-height:1.3;">
                            {{ $borrowing->book?->title ?? '(deleted book)' }}
                        </p>
                        <p style="font-size:0.7rem;color:#9ca3af;margin:2px 0 0 0;">ID: #{{ $borrowing->book_id }}</p>
                    </div>
                </div>

                {{-- Author --}}
                <div>
                    <span class="mb-mobile-label">Author</span>
                    <p style="font-size:0.85rem;color:#4b5563;margin:0;">{{ $borrowing->book?->author ?? 'Unknown' }}</p>
                </div>

                {{-- Shelf --}}
                <div>
                    <span class="mb-mobile-label">Shelf</span>
                    <p style="font-size:0.85rem;color:#4b5563;margin:0;">{{ $borrowing->book?->shelf_number ?? '—' }}</p>
                </div>

                {{-- Time Remaining --}}
                <div>
                    <span class="mb-mobile-label">Time Remaining</span>
                    <p style="font-size:0.85rem;font-weight:600;margin:0;
                              color: {{ $isOverdue ? '#dc2626' : ($daysLeft <= 7 ? '#d97706' : '#059669') }};">
                        {{ $timeText }}
                    </p>
                    <p style="font-size:0.7rem;color:#9ca3af;margin:2px 0 0 0;">
                        Due: {{ $borrowing->due_date->format('M d, Y') }}
                    </p>
                </div>

                {{-- Status --}}
                <div>
                    <span class="mb-mobile-label">Status</span>
                    <span class="mb-status-badge {{ $statusClass }}">{{ $statusText }}</span>
                </div>

                {{-- Actions --}}
                <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap;">
                    <button type="button"
                            onclick='openDetails(@json($borrowing->id), @json($borrowing->toArray()), @json($institution->toArray()), @json($borrowing->book?->toArray()))'
                            class="mb-action-btn mb-btn-details">
                        <i class="ti ti-eye"></i> Details
                    </button>

                    @if($borrowing->status === 'borrowed')
                        <form method="POST"
                              action="{{ route('institution.my-borrowings.request-return', $borrowing->id) }}"
                              onsubmit="return confirm('Request return? The librarian will confirm when received.')"
                              style="margin:0;">
                            @csrf
                            <button type="submit" class="mb-action-btn mb-btn-return">
                                <i class="ti ti-arrow-back-up"></i> Return
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="mb-empty">
                <div class="mb-empty-icon"><i class="ti ti-book-off"></i></div>
                <h3 style="font-size:1.15rem;font-weight:700;color:#374151;margin:0 0 0.5rem 0;">
                    No borrowings yet
                </h3>
                <p style="color:#9ca3af;font-size:0.9rem;margin:0;">
                    Books you borrow from {{ $institution->name }} will appear here.
                </p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div style="margin-top: 2rem;">
        {{ $borrowings->appends(request()->query())->links() }}
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MESSAGES DRAWER                                               --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="mbDrawerOverlay" onclick="closeMessagesDrawer()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); backdrop-filter:blur(4px); z-index:1040;"></div>

<div id="mbMessagesDrawer"
     style="position:fixed; top:0; right:0; height:100%; width:400px; max-width:100%; background:#fff; box-shadow:-10px 0 40px rgba(0,0,0,0.15); z-index:1041; transform:translateX(100%); transition:transform 0.3s ease; display:flex; flex-direction:column;">

    <div style="padding:16px; border-bottom:1px solid #e5e7eb; background:#f9fafb; display:flex; justify-content:space-between; align-items:center;">
        <h3 style="font-weight:800;font-size:0.95rem;color:#1f2937;margin:0;display:flex;align-items:center;gap:8px;">
            <i class="ti ti-message-circle" style="color:#6366f1;"></i>
            Messages
            @if($unreadMessageCount > 0)
                <span style="background:#fee2e2;color:#dc2626;font-size:0.65rem;padding:2px 8px;border-radius:999px;font-weight:800;">
                    {{ $unreadMessageCount }} new
                </span>
            @endif
        </h3>

        <div style="display:flex;align-items:center;gap:12px;">
            @if($unreadMessageCount > 0)
                <form method="POST" action="{{ route('institution.my-borrowings.mark-messages-read') }}" style="margin:0;">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:#6366f1;font-size:0.72rem;font-weight:700;cursor:pointer;padding:0;">
                        Mark all read
                    </button>
                </form>
            @endif
            <button type="button" onclick="closeMessagesDrawer()" style="background:none;border:none;color:#9ca3af;font-size:1.2rem;cursor:pointer;padding:0;">
                <i class="ti ti-x"></i>
            </button>
        </div>
    </div>

    <div style="flex:1; overflow-y:auto;">
        @forelse($messages as $msg)
            <div class="mb-msg-card {{ !$msg->is_read ? 'unread' : '' }}">
                <div class="mb-msg-header">
                    <span class="mb-msg-title">{{ $msg->title }}</span>
                    <span style="font-size:0.65rem;color:#9ca3af;white-space:nowrap;">{{ $msg->created_at->diffForHumans() }}</span>
                </div>
                <div class="mb-msg-meta">
                    <span style="color:#4f46e5;font-weight:600;">
                        <i class="ti ti-building"></i> {{ $msg->institution_name }}
                    </span>
                    <span>•</span>
                    <span><i class="ti ti-user"></i> {{ $msg->sender_name }} ({{ $msg->sender_role }})</span>
                </div>
                <p class="mb-msg-body">{{ $msg->message }}</p>
            </div>
        @empty
            <div style="padding:3rem 1rem;text-align:center;color:#9ca3af;">
                <i class="ti ti-inbox" style="font-size:2.5rem;display:block;margin-bottom:0.5rem;opacity:0.5;"></i>
                <p style="font-size:0.85rem;margin:0;">No messages yet</p>
            </div>
        @endforelse
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- DETAILS MODAL                                                 --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="mbDetailsModal"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); backdrop-filter:blur(4px); z-index:1050; align-items:center; justify-content:center; padding:16px;">
    <div class="mb-modal" onclick="event.stopPropagation()">
        <div class="mb-modal-header">
            <h3 style="font-size:1rem;font-weight:800;margin:0;display:flex;align-items:center;gap:8px;">
                <i class="ti ti-info-circle"></i> Borrow Details
            </h3>
            <button type="button" onclick="closeDetails()"
                    style="color:#fff;background:none;border:none;cursor:pointer;font-size:1.3rem;padding:0;">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <div class="mb-modal-body" id="mbDetailsContent"></div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- JAVASCRIPT                                                    --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<script>
    // ─── Drawer controls ────────────────────────────────────────
    function openMessagesDrawer() {
        document.getElementById('mbDrawerOverlay').style.display = 'block';
        document.getElementById('mbMessagesDrawer').style.transform = 'translateX(0)';
    }
    function closeMessagesDrawer() {
        document.getElementById('mbDrawerOverlay').style.display = 'none';
        document.getElementById('mbMessagesDrawer').style.transform = 'translateX(100%)';
    }

    // ─── Details modal ──────────────────────────────────────────
    function esc(t) {
        const d = document.createElement('div');
        d.textContent = t ?? '';
        return d.innerHTML;
    }

    function openDetails(borrowingId, borrowing, institution, book) {
        if (!borrowing) return;

        const cover = book?.cover_image
            ? `<img src="/media/${book.cover_image}" style="width:80px;height:112px;border-radius:8px;object-fit:cover;border:1px solid var(--warm-border);">`
            : `<div style="width:80px;height:112px;background:#F5EEE5;border-radius:8px;display:flex;align-items:center;justify-content:center;border:1px solid var(--warm-border);"><i class="ti ti-book" style="font-size:2rem;color:#B94E22;"></i></div>`;

        const borrowedAt = borrowing.borrowed_at
            ? new Date(borrowing.borrowed_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
            : '—';
        const dueAt = borrowing.due_date
            ? new Date(borrowing.due_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
            : '—';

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

        document.getElementById('mbDetailsContent').innerHTML = `
            <div style="display:flex;gap:20px;margin-bottom:20px;">
                ${cover}
                <div style="min-width:0;flex:1;">
                    <h4 style="font-weight:800;font-size:1.1rem;color:var(--warm-text);margin:0;line-height:1.3;">
                        ${esc(book?.title || 'Unknown')}
                    </h4>
                    <p style="font-size:.85rem;color:var(--warm-text-soft);margin-top:6px;">by ${esc(book?.author || 'Unknown')}</p>
                    ${book?.shelf_number ? `<p style="font-size:.75rem;color:var(--warm-text-soft);margin-top:6px;"><i class="ti ti-map-pin"></i> ${esc(book.shelf_number)}</p>` : ''}
                    <p style="font-size:.75rem;color:var(--warm-text-soft);margin-top:6px;"><i class="ti ti-building"></i> ${esc(institution?.name || 'Unknown')}</p>
                </div>
            </div>

            <div style="background:#F8F3EC;border-radius:10px;padding:14px;margin-bottom:16px;text-align:center;">
                <p style="font-size:.7rem;text-transform:uppercase;letter-spacing:.05em;color:var(--warm-text-soft);font-weight:700;margin:0 0 6px 0;">Time Remaining</p>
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
                ${borrowing.notes ? `<div style="padding:10px 0;"><p style="color:var(--warm-text-soft);margin:0 0 4px 0;">Notes from librarian</p><p style="color:var(--warm-text);font-size:.8rem;margin:0;">${esc(borrowing.notes)}</p></div>` : ''}
            </div>
        `;

        const modal = document.getElementById('mbDetailsModal');
        modal.style.display = 'flex';
    }

    function closeDetails() {
        document.getElementById('mbDetailsModal').style.display = 'none';
    }

    // Close modal when clicking backdrop
    document.getElementById('mbDetailsModal').addEventListener('click', function (e) {
        if (e.target === this) closeDetails();
    });

    // Escape key closes drawer + modal
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMessagesDrawer();
            closeDetails();
        }
    });
</script>

@endsection