@extends('layouts.librarian')

@section('title', 'Shelf Management')
@section('page-title', '🗄️ Shelf Management')

@section('content')

<style>
    /* ==========================================
       PREMIUM WARM EDITORIAL SHELF INDEX
       — Enhanced card borders for clear separation
    ========================================== */
    .shelf-index-bg {
        background: #f4f2ef;   /* slightly darker than #f8f8f7 for card contrast */
        color: #34271F;
        min-height: 100vh;
    }

    .shelf-index-header p {
        color: #927D6D;
        font-size: 0.875rem;
        margin: 0;
        font-weight: 500;
    }

    /* Primary button */
    .btn-shelf-index-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 24px;
        border-radius: 11px;
        background: linear-gradient(135deg, #D9571B, #A94319);
        color: #fff;
        border: 1px solid #A94319;
        font-weight: 700;
        font-size: 0.875rem;
        transition: all 0.25s ease;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(169, 67, 25, 0.22);
    }
    .btn-shelf-index-primary:hover {
        background: linear-gradient(135deg, #E87A3F, #D9571B);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(169, 67, 25, 0.32);
    }

    /* ==========================================
       STATS CARDS
    ========================================== */
    .shelf-stat-card {
        background: #FFFDFA;
        border: 1.5px solid #E0D6C7;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow:
            0 1px 2px rgba(67, 44, 28, 0.05),
            0 4px 12px rgba(67, 44, 28, 0.04);
        transition: all 0.25s ease;
    }
    .shelf-stat-card:hover {
        transform: translateY(-3px);
        border-color: #C9A876;
        box-shadow:
            0 2px 4px rgba(67, 44, 28, 0.08),
            0 10px 24px rgba(169, 67, 25, 0.1);
    }
    .shelf-stat-card .num {
        font-size: 1.75rem;
        font-weight: 800;
        color: #34271F;
        line-height: 1.05;
        margin: 0;
        letter-spacing: -0.02em;
    }
    .shelf-stat-card .lbl {
        font-size: 0.68rem;
        color: #927D6D;
        margin: 6px 0 0 0;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
    }

    /* ==========================================
       FILTER PANEL
    ========================================== */
    .shelf-filter-panel {
        background: #FFFDFA;
        border: 1.5px solid #E0D6C7;
        border-radius: 14px;
        padding: 14px 18px;
        box-shadow:
            0 1px 2px rgba(67, 44, 28, 0.05),
            0 4px 12px rgba(67, 44, 28, 0.04);
    }
    .shelf-filter-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: nowrap;
    }
    .shelf-filter-row .search-wrap {
        flex: 1;
        min-width: 0;
    }
    .shelf-input {
        width: 100%;
        padding: 10px 16px;
        background: #F8F3EC;
        border: 1px solid #E0D6C7;
        border-radius: 10px;
        color: #34271F;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        outline: none;
    }
    .shelf-input::placeholder { color: #A89783; }
    .shelf-input:focus {
        border-color: #D9571B;
        background: #FFFDFA;
        box-shadow: 0 0 0 3px rgba(217, 87, 27, 0.1);
    }
    .shelf-select {
        flex-shrink: 0;
        width: 160px;
        padding: 10px 36px 10px 14px;
        background: #F8F3EC;
        border: 1px solid #E0D6C7;
        border-radius: 10px;
        color: #34271F;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23927D6D' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        cursor: pointer;
    }
    .shelf-select:focus {
        border-color: #D9571B;
        background-color: #FFFDFA;
        box-shadow: 0 0 0 3px rgba(217, 87, 27, 0.1);
    }
    .shelf-btn-filter {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        background: linear-gradient(135deg, #D9571B, #A94319);
        color: #fff;
        border: 1px solid #A94319;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(169, 67, 25, 0.18);
    }
    .shelf-btn-filter:hover {
        background: linear-gradient(135deg, #E87A3F, #D9571B);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(169, 67, 25, 0.28);
    }
    .shelf-btn-clear {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        background: #F5E9DD;
        color: #A94319;
        border: 1px solid #E8DCCE;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .shelf-btn-clear:hover {
        background: #F3ECE2;
        border-color: #D9A47D;
        color: #7A2E10;
    }

    @media (max-width: 720px) {
        .shelf-filter-row { flex-wrap: wrap; }
        .shelf-filter-row .search-wrap { flex: 1 0 100%; }
        .shelf-select { flex: 1; width: auto; }
    }

    /* ==========================================
       SHELF CARDS — STRONGER, CLEAR SEPARATION
    ========================================== */
    .shelf-card {
        position: relative;
        background: #FFFDFA;
        /* Stronger, warmer border — visible against the page bg */
        border: 1.5px solid #D9C7AF;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        /* Deeper shadow to lift the card off the page */
        box-shadow:
            0 1px 3px rgba(67, 44, 28, 0.08),
            0 6px 18px rgba(67, 44, 28, 0.07);
    }
    .shelf-card:hover {
        transform: translateY(-4px);
        border-color: #C9A876;
        box-shadow:
            0 2px 6px rgba(67, 44, 28, 0.1),
            0 20px 48px rgba(169, 67, 25, 0.16);
    }

    /* Optional inner highlight for extra polish */
    .shelf-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 15px;
        pointer-events: none;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
    }

    .shelf-card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    /* Head */
    .shelf-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }
    .shelf-card-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: #34271F;
        margin: 0;
        line-height: 1.3;
        letter-spacing: -0.01em;
    }
    .shelf-card-code {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 6px;
        font-size: 0.72rem;
        color: #927D6D;
        font-weight: 600;
    }
    .shelf-card-code strong {
        font-family: 'Courier New', monospace;
        color: #A94319;
        font-weight: 800;
        letter-spacing: 0.02em;
        background: #F5E9DD;
        padding: 2px 8px;
        border-radius: 5px;
        border: 1px solid #E8DCCE;
    }

    /* Status pills */
    .shelf-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        white-space: nowrap;
        letter-spacing: 0.02em;
        flex-shrink: 0;
    }
    .shelf-pill.active   { background: #E3F1E5; color: #287443; border: 1px solid #B9DCC0; }
    .shelf-pill.full     { background: #FBE5E5; color: #A94319; border: 1px solid #F2C2C2; }
    .shelf-pill.inactive { background: #F5EEE5; color: #927D6D; border: 1px solid #EAE0D3; }

    /* Tags */
    .shelf-card-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .shelf-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
        border: 1px solid #E0D6C7;
        background: #F8F3EC;
        color: #655348;
    }
    .shelf-tag.category {
        background: #F5E9DD;
        border-color: #E8DCCE;
        color: #A94319;
    }

    /* Metrics */
    .shelf-metrics {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1px;
        background: #E0D6C7;
        border: 1px solid #E0D6C7;
        border-radius: 10px;
        overflow: hidden;
    }
    .shelf-metric {
        background: #FFFDFA;
        padding: 10px 12px;
        text-align: center;
    }
    .shelf-metric .m-val {
        font-size: 0.95rem;
        font-weight: 800;
        color: #34271F;
        line-height: 1.1;
        letter-spacing: -0.01em;
    }
    .shelf-metric .m-val.accent { color: #A94319; }
    .shelf-metric .m-lbl {
        font-size: 0.62rem;
        color: #927D6D;
        margin-top: 3px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
    }

    /* Progress */
    .shelf-progress-block {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .shelf-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .shelf-progress-label .left  { color: #927D6D; }
    .shelf-progress-label .right { color: #A94319; font-weight: 800; }
    .shelf-progress-track {
        width: 100%;
        height: 8px;
        background: #F0EBE2;
        border-radius: 999px;
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(67, 44, 28, 0.06);
    }
    .shelf-progress-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.6s ease;
        background: linear-gradient(90deg, #D9571B, #A94319);
        box-shadow: 0 0 8px rgba(217, 87, 27, 0.3);
    }
    .shelf-progress-fill.warn {
        background: linear-gradient(90deg, #F97316, #EA580C);
        box-shadow: 0 0 8px rgba(249, 115, 22, 0.3);
    }
    .shelf-progress-fill.danger {
        background: linear-gradient(90deg, #F87171, #DC2626);
        box-shadow: 0 0 8px rgba(220, 38, 38, 0.3);
    }

    .shelf-card-description {
        font-size: 0.8rem;
        color: #927D6D;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        padding-top: 2px;
    }

    /* Actions */
    .shelf-card-actions {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 12px 16px;
        border-top: 1.5px solid #E0D6C7;
        background: #FBF6EF;
    }
    .shelf-action-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid transparent;
        background: none;
        cursor: pointer;
    }
    .shelf-action-link.view { color: #A94319; }
    .shelf-action-link.view:hover {
        background: #FFFDFA;
        border-color: #E8DCCE;
        color: #7A2E10;
        box-shadow: 0 2px 6px rgba(169, 67, 25, 0.1);
    }
    .shelf-action-link.edit { color: #2563eb; }
    .shelf-action-link.edit:hover {
        background: #EFF6FF;
        border-color: #BFDBFE;
        color: #1d4ed8;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.1);
    }
    .shelf-action-link.delete { color: #DC2626; }
    .shelf-action-link.delete:hover {
        background: #FBE5E5;
        border-color: #F2C2C2;
        color: #B91C1C;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.1);
    }

    /* Empty state */
    .shelf-empty-state {
        background: linear-gradient(180deg, #FFFDFA, #FBF6EF);
        border: 1.5px dashed #C9A876;
        border-radius: 20px;
        padding: 72px 24px;
        text-align: center;
    }
    .shelf-empty-state i {
        font-size: 4.5rem;
        color: #D9C7AF;
        display: block;
        margin-bottom: 20px;
    }
    .shelf-empty-state h3 {
        font-size: 1.375rem;
        font-weight: 800;
        color: #34271F;
        margin-bottom: 8px;
    }
    .shelf-empty-state p {
        color: #927D6D;
        font-size: 0.9rem;
        margin: 0 0 24px 0;
    }

    /* Pagination */
    .pagination {
        display: flex;
        gap: 6px;
        justify-content: center;
        margin-top: 32px;
        flex-wrap: wrap;
    }
    .pagination span,
    .pagination a {
        padding: 8px 14px;
        border-radius: 8px;
        border: 1.5px solid #E0D6C7;
        background: #FFFDFA;
        color: #34271F;
        text-decoration: none;
        transition: all 0.2s;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .pagination a:hover {
        border-color: #C9A876;
        background: #FBF6EF;
        color: #A94319;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(169, 67, 25, 0.1);
    }
    .pagination .active span {
        background: linear-gradient(135deg, #D9571B, #A94319);
        border-color: #A94319;
        color: white;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(169, 67, 25, 0.25);
    }
</style>

<div class="shelf-index-bg" style="padding: 28px 0;">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Header --}}
        <div class="shelf-index-header flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div><p>Organize your library shelves and locations</p></div>
            <div class="flex gap-3">
                <a href="{{ route('librarian.shelves.create') }}" class="btn-shelf-index-primary">
                    <i class="ti ti-plus"></i> Add New Shelf
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
            <div class="shelf-stat-card">
                <p class="num">{{ $stats['total'] ?? 0 }}</p>
                <p class="lbl">Total Shelves</p>
            </div>
            <div class="shelf-stat-card">
                <p class="num">{{ $stats['active'] ?? 0 }}</p>
                <p class="lbl">✅ Active</p>
            </div>
            <div class="shelf-stat-card">
                <p class="num">{{ $stats['full'] ?? 0 }}</p>
                <p class="lbl">🔴 Full</p>
            </div>
            <div class="shelf-stat-card">
                <p class="num">{{ $stats['inactive'] ?? 0 }}</p>
                <p class="lbl">⚪ Inactive</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="shelf-filter-panel mb-6">
            <form method="GET" class="shelf-filter-row">
                <div class="search-wrap">
                    <input type="text" name="search"
                           placeholder="Search by name, code, or category..."
                           value="{{ request('search') }}"
                           class="shelf-input">
                </div>
                <select name="status" class="shelf-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>✅ Active</option>
                    <option value="full" {{ request('status') == 'full' ? 'selected' : '' }}>🔴 Full</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>⚪ Inactive</option>
                </select>
                <button type="submit" class="shelf-btn-filter">
                    <i class="ti ti-search"></i> Filter
                </button>
                <a href="{{ route('librarian.shelves.index') }}" class="shelf-btn-clear">
                    <i class="ti ti-x"></i> Clear
                </a>
            </form>
        </div>

        {{-- Shelves --}}
        @if($shelves->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($shelves as $shelf)
                    @php
                        $percentage = $shelf->capacity > 0 ? round(($shelf->current_count / $shelf->capacity) * 100) : 0;
                        $barClass = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warn' : '');
                    @endphp
                    <div class="shelf-card">
                        <div class="shelf-card-body">

                            <div class="shelf-card-head">
                                <div class="min-w-0">
                                    <h3 class="shelf-card-title">{{ $shelf->name }}</h3>
                                    <span class="shelf-card-code">
                                        <i class="ti ti-hash"></i>
                                        <strong>{{ $shelf->code }}</strong>
                                    </span>
                                </div>
                                <div>
                                    @if($shelf->status === 'full')
                                        <span class="shelf-pill full">🔴 Full</span>
                                    @elseif($shelf->status === 'active')
                                        <span class="shelf-pill active">🟢 Active</span>
                                    @else
                                        <span class="shelf-pill inactive">⚪ Inactive</span>
                                    @endif
                                </div>
                            </div>

                            @if($shelf->category || $shelf->floor || $shelf->section || $shelf->column)
                                <div class="shelf-card-tags">
                                    @if($shelf->category)
                                        <span class="shelf-tag category">
                                            <i class="ti ti-tag"></i> {{ $shelf->category }}
                                        </span>
                                    @endif
                                    @if($shelf->floor)
                                        <span class="shelf-tag">🏢 {{ $shelf->floor }}</span>
                                    @endif
                                    @if($shelf->section)
                                        <span class="shelf-tag">📂 {{ $shelf->section }}</span>
                                    @endif
                                    @if($shelf->column)
                                        <span class="shelf-tag">📐 {{ $shelf->column }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="shelf-metrics">
                                <div class="shelf-metric">
                                    <div class="m-val">{{ $shelf->books()->count() }}</div>
                                    <div class="m-lbl">Books</div>
                                </div>
                                <div class="shelf-metric">
                                    <div class="m-val accent">{{ $shelf->current_count }}/{{ $shelf->capacity }}</div>
                                    <div class="m-lbl">Capacity</div>
                                </div>
                            </div>

                            <div class="shelf-progress-block">
                                <div class="shelf-progress-label">
                                    <span class="left">Capacity usage</span>
                                    <span class="right">{{ $percentage }}%</span>
                                </div>
                                <div class="shelf-progress-track">
                                    <div class="shelf-progress-fill {{ $barClass }}" style="width: {{ $percentage }}%;"></div>
                                </div>
                            </div>

                            @if($shelf->description)
                                <p class="shelf-card-description">{{ $shelf->description }}</p>
                            @endif
                        </div>

                        <div class="shelf-card-actions">
                            <a href="{{ route('librarian.shelves.show', $shelf) }}" class="shelf-action-link view">
                                <i class="ti ti-eye"></i> View
                            </a>
                            <a href="{{ route('librarian.shelves.edit', $shelf) }}" class="shelf-action-link edit">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('librarian.shelves.destroy', $shelf) }}"
                                  onsubmit="return confirm('Delete this shelf? This will remove all books from it.')"
                                  class="ml-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="shelf-action-link delete">
                                    <i class="ti ti-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $shelves->withQueryString()->links() }}</div>
        @else
            <div class="shelf-empty-state">
                <i class="ti ti-layout-grid"></i>
                <h3>No Shelves Found</h3>
                <p>Start organizing your library by creating shelves.</p>
                <a href="{{ route('librarian.shelves.create') }}" class="btn-shelf-index-primary inline-flex">
                    <i class="ti ti-plus"></i> Create First Shelf
                </a>
            </div>
        @endif
    </div>
</div>

@endsection