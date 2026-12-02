@extends('layouts.librarian')

@section('title', $shelf->name)
@section('page-title', '🗄️ ' . $shelf->name)

@section('content')

<style>
    /* ==========================================
       WARM EDITORIAL SHELF VIEW
    ========================================== */
    .shelf-detail-bg {
        background: #f8f8f7;
        color: #34271F;
    }

    .shelf-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #A94319;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s;
    }
    .shelf-back-link:hover { color: #7A2E10; }

    /* Header card */
    .shelf-header {
        background: #FFFDFA;
        border: 1px solid #EDE5D9;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
        overflow: hidden;
        position: relative;
    }
    .shelf-header::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #A94319, #D9571B, #E27A3F);
    }
    .shelf-header-inner {
        padding: 22px 24px;
    }
    .shelf-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #34271F;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin: 0;
    }
    .shelf-code-label {
        font-size: 0.875rem;
        color: #927D6D;
        margin-top: 4px;
    }
    .shelf-code-label strong {
        font-family: 'Courier New', monospace;
        color: #A94319;
        font-weight: 700;
    }

    /* Status pill */
    .shelf-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }
    .shelf-status-pill.active {
        background: #E3F1E5; color: #287443; border: 1px solid #B9DCC0;
    }
    .shelf-status-pill.full {
        background: #FBE5E5; color: #A94319; border: 1px solid #F2C2C2;
    }
    .shelf-status-pill.inactive {
        background: #F5EEE5; color: #927D6D; border: 1px solid #EAE0D3;
    }

    /* Stat box */
    .shelf-stat-box {
        background: #F8F3EC;
        border: 1px solid #EDE5D9;
        border-radius: 12px;
        padding: 14px 16px;
        text-align: center;
    }
    .shelf-stat-box .num {
        font-size: 1.5rem;
        font-weight: 800;
        color: #A94319;
        line-height: 1.1;
    }
    .shelf-stat-box .num.accent { color: #D9571B; }
    .shelf-stat-box .num.small {
        font-size: 1rem;
        word-break: break-word;
    }
    .shelf-stat-box .lbl {
        font-size: 0.65rem;
        color: #927D6D;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
    }

    /* Progress bar */
    .shelf-progress-wrap { margin-top: 18px; }
    .shelf-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: #927D6D;
        margin-bottom: 6px;
        font-weight: 500;
    }
    .shelf-progress-track {
        width: 100%;
        height: 10px;
        background: #EDE5D9;
        border-radius: 999px;
        overflow: hidden;
    }
    .shelf-progress-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.6s ease;
        background: linear-gradient(90deg, #D9571B, #A94319);
    }
    .shelf-progress-fill.warn {
        background: linear-gradient(90deg, #F97316, #EA580C);
    }
    .shelf-progress-fill.danger {
        background: linear-gradient(90deg, #DC2626, #B91C1C);
    }

    /* Info panels */
    .shelf-info-panel {
        background: #F8F3EC;
        border: 1px solid #EDE5D9;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }
    .shelf-info-panel h3 {
        font-weight: 700;
        color: #34271F;
        font-size: 0.9rem;
        margin: 0 0 6px 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .shelf-info-panel h3 i {
        color: #B94E22;
    }
    .shelf-info-panel p {
        color: #655348;
        font-size: 0.85rem;
        line-height: 1.6;
        margin: 0;
    }

    /* Location chips */
    .location-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }
    .location-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #FFFDFA;
        border: 1px solid #EDE5D9;
        color: #655348;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 999px;
    }

    /* Buttons */
    .btn-shelf-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 10px;
        background: #D9571B;
        color: #fff;
        border: 1px solid #D9571B;
        font-weight: 700;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-shelf-primary:hover {
        background: #A94319;
        border-color: #A94319;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(169, 67, 25, 0.25);
    }
    .btn-shelf-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 10px;
        background: #FFFDFA;
        color: #A94319;
        border: 1px solid #F2C2C2;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-shelf-danger:hover {
        background: #FBE5E5;
        border-color: #E8A5A5;
        color: #7A2E10;
    }

    /* Books list section */
    .shelf-books-panel {
        background: #FFFDFA;
        border: 1px solid #EDE5D9;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
        overflow: hidden;
        margin-top: 20px;
    }
    .shelf-books-header {
        padding: 16px 24px;
        border-bottom: 1px solid #EDE5D9;
        background: #F8F3EC;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .shelf-books-header h3 {
        font-weight: 700;
        color: #34271F;
        font-size: 0.95rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .shelf-books-header h3 i {
        color: #A94319;
    }
    .shelf-books-header .count-pill {
        font-size: 0.7rem;
        font-weight: 700;
        background: #F5E9DD;
        color: #A94319;
        padding: 3px 10px;
        border-radius: 999px;
    }

    .shelf-book-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px;
        border-bottom: 1px solid #F0EBE2;
        transition: background 0.15s ease;
        gap: 12px;
    }
    .shelf-book-row:last-child { border-bottom: none; }
    .shelf-book-row:hover { background: #FBF6EF; }

    .shelf-book-cover {
        width: 42px;
        height: 58px;
        border-radius: 6px;
        overflow: hidden;
        flex-shrink: 0;
        background: linear-gradient(135deg, #F5EEE5, #EAE0D3);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .shelf-book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .shelf-book-cover i {
        color: #B94E22;
        font-size: 1.25rem;
    }

    .shelf-book-title {
        font-weight: 700;
        color: #34271F;
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.3;
    }
    .shelf-book-author {
        font-size: 0.75rem;
        color: #927D6D;
        margin: 2px 0 0 0;
    }

    /* Book status badges */
    .book-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .book-badge.approved {
        background: #E3F1E5; color: #287443; border: 1px solid #B9DCC0;
    }
    .book-badge.pending {
        background: #F5E9DD; color: #A94319; border: 1px solid #E8DCCE;
    }
    .book-badge.rejected {
        background: #FBE5E5; color: #A94319; border: 1px solid #F2C2C2;
    }

    /* Action icon links */
    .shelf-icon-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        color: #B94E22;
        background: #F8F3EC;
        border: 1px solid #EDE5D9;
        transition: all 0.15s ease;
        text-decoration: none;
        font-size: 1rem;
    }
    .shelf-icon-link:hover {
        background: #F5E9DD;
        border-color: #D9A47D;
        color: #A94319;
    }
    .shelf-icon-link.edit {
        color: #2563eb;
    }
    .shelf-icon-link.edit:hover {
        color: #1d4ed8;
        border-color: #93C5FD;
    }

    /* Empty state */
    .shelf-empty {
        padding: 48px 24px;
        text-align: center;
        color: #927D6D;
    }
    .shelf-empty i {
        font-size: 3rem;
        color: rgba(169, 67, 25, 0.15);
        display: block;
        margin-bottom: 12px;
    }
    .shelf-empty p {
        margin: 0 0 12px 0;
        font-size: 0.9rem;
    }

    @media (max-width: 640px) {
        .shelf-title { font-size: 1.25rem; }
        .shelf-book-row { padding: 12px 16px; }
        .shelf-books-header { padding: 14px 16px; }
    }
</style>

<div class="shelf-detail-bg" style="padding: 20px 0;">

    <div class="max-w-5xl mx-auto px-4">

        {{-- Back link --}}
        <div class="mb-5">
            <a href="{{ route('librarian.shelves.index') }}" class="shelf-back-link">
                <i class="ti ti-arrow-left"></i> Back to Shelves
            </a>
        </div>

        {{-- ============================================================
             SHELF HEADER
        ============================================================ --}}
        <div class="shelf-header">
            <div class="shelf-header-inner">

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3 mb-5">
                    <div>
                        <h1 class="shelf-title">{{ $shelf->name }}</h1>
                        <p class="shelf-code-label">
                            Code: <strong>{{ $shelf->code }}</strong>
                        </p>
                    </div>
                    <div>
                        @if($shelf->status === 'full')
                            <span class="shelf-status-pill full">🔴 Full</span>
                        @elseif($shelf->status === 'active')
                            <span class="shelf-status-pill active">🟢 Active</span>
                        @else
                            <span class="shelf-status-pill inactive">⚪ Inactive</span>
                        @endif
                    </div>
                </div>

                {{-- Stats grid --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="shelf-stat-box">
                        <p class="num">{{ $shelf->books()->count() }}</p>
                        <p class="lbl">Books</p>
                    </div>
                    <div class="shelf-stat-box">
                        <p class="num accent">{{ $shelf->current_count }}/{{ $shelf->capacity }}</p>
                        <p class="lbl">Capacity</p>
                    </div>
                    <div class="shelf-stat-box">
                        <p class="num">{{ $shelf->getAvailableSlots() }}</p>
                        <p class="lbl">Available Slots</p>
                    </div>
                    <div class="shelf-stat-box">
                        <p class="num small">{{ $shelf->category ?? '—' }}</p>
                        <p class="lbl">Category</p>
                    </div>
                </div>

                {{-- Capacity progress --}}
                @php
                    $barClass = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warn' : '');
                @endphp
                <div class="shelf-progress-wrap">
                    <div class="shelf-progress-label">
                        <span>Capacity Usage</span>
                        <span>{{ $shelf->current_count }} / {{ $shelf->capacity }} ({{ $percentage }}%)</span>
                    </div>
                    <div class="shelf-progress-track">
                        <div class="shelf-progress-fill {{ $barClass }}" style="width: {{ $percentage }}%;"></div>
                    </div>
                </div>

                {{-- Description --}}
                @if($shelf->description)
                    <div class="shelf-info-panel">
                        <h3>
                            <i class="ti ti-align-left"></i> Description
                        </h3>
                        <p>{{ $shelf->description }}</p>
                    </div>
                @endif

                {{-- Location --}}
                @if($shelf->getFullLocationAttribute() && $shelf->getFullLocationAttribute() !== ' |  |  | ')
                    <div class="shelf-info-panel">
                        <h3>
                            <i class="ti ti-map-pin"></i> Location
                        </h3>
                        <p>{{ $shelf->getFullLocationAttribute() }}</p>
                        <div class="location-chips">
                            @if($shelf->floor)
                                <span class="location-chip">🏢 Floor: {{ $shelf->floor }}</span>
                            @endif
                            @if($shelf->section)
                                <span class="location-chip">📂 Section: {{ $shelf->section }}</span>
                            @endif
                            @if($shelf->column)
                                <span class="location-chip">📐 Column: {{ $shelf->column }}</span>
                            @endif
                            @if($shelf->row)
                                <span class="location-chip">📏 Row: {{ $shelf->row }}</span>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="flex flex-wrap gap-3 mt-5">
                    <a href="{{ route('librarian.shelves.edit', $shelf) }}" class="btn-shelf-primary">
                        <i class="ti ti-edit"></i> Edit Shelf
                    </a>
                    <form method="POST" action="{{ route('librarian.shelves.destroy', $shelf) }}"
                          onsubmit="return confirm('Delete this shelf?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-shelf-danger">
                            <i class="ti ti-trash"></i> Delete Shelf
                        </button>
                    </form>
                </div>

            </div>
        </div>

        {{-- ============================================================
             BOOKS ON THIS SHELF
        ============================================================ --}}
        <div class="shelf-books-panel">
            <div class="shelf-books-header">
                <h3>
                    <i class="ti ti-books"></i> Books on this Shelf
                </h3>
                <span class="count-pill">{{ $books->count() }} total</span>
            </div>

            @if($books->count() > 0)
                <div>
                    @foreach($books as $book)
                        <div class="shelf-book-row">
                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                <div class="shelf-book-cover">
                                    @if($book->cover_image)
                                        <img src="{{ url('media/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                    @else
                                        <i class="ti ti-book"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="shelf-book-title truncate">{{ $book->title }}</p>
                                    <p class="shelf-book-author truncate">{{ $book->author ?? 'Unknown' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                <span class="book-badge {{ $book->status }}">
                                    {{ ucfirst($book->status) }}
                                </span>
                                <a href="{{ route('librarian.books.show', $book) }}"
                                   class="shelf-icon-link" title="View">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('librarian.books.edit', $book) }}"
                                   class="shelf-icon-link edit" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="shelf-empty">
                    <i class="ti ti-books"></i>
                    <p>No books on this shelf yet.</p>
                    <a href="{{ route('librarian.books.create') }}" class="btn-shelf-primary inline-flex">
                        <i class="ti ti-plus"></i> Add a Book
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>

@endsection