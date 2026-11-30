@extends('layouts.library')

@section('title', $shelf->name . ' - ' . $institution->name)

@section('content')

<style>
/* ==========================================
   JLIBRARY — WARM EDITORIAL SHELF PAGE
========================================== */

.shelf-detail-bg {
    background: #f8f8f7;
    min-height: 100vh;
    color: #34271F;
}

/* --- Back link --- */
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
.shelf-back-link:hover {
    color: #7A2E10;
}

/* --- Shelf header card --- */
.shelf-header {
    background: #FFFDFA;
    border: 1px solid #EDE5D9;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
    padding: 24px;
    position: relative;
    overflow: hidden;
}
.shelf-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, #A94319, #D9571B, #E27A3F);
}
.shelf-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #34271F;
    letter-spacing: -0.02em;
    line-height: 1.2;
}
.shelf-meta {
    color: #927D6D;
    font-size: 0.875rem;
}
.shelf-meta strong {
    color: #655348;
    font-weight: 600;
}

/* --- Status pill --- */
.shelf-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.02em;
}
.shelf-status-pill.active {
    background: #E3F1E5;
    color: #287443;
    border: 1px solid #B9DCC0;
}
.shelf-status-pill.full {
    background: #FBE5E5;
    color: #A94319;
    border: 1px solid #F2C2C2;
}
.shelf-status-pill.inactive {
    background: #F5EEE5;
    color: #927D6D;
    border: 1px solid #EAE0D3;
}

/* --- Stat box --- */
.shelf-stat-box {
    background: #F8F3EC;
    border: 1px solid #EDE5D9;
    border-radius: 12px;
    padding: 12px 18px;
    text-align: center;
    min-width: 100px;
}
.shelf-stat-box .num {
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 1.1;
    color: #A94319;
}
.shelf-stat-box .num.accent {
    color: #D9571B;
}
.shelf-stat-box .lbl {
    font-size: 0.65rem;
    color: #927D6D;
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 600;
}

/* --- Progress bar --- */
.shelf-progress-wrap {
    margin-top: 18px;
}
.shelf-progress-label {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: #927D6D;
    margin-bottom: 6px;
    font-weight: 500;
}
.shelf-progress-track {
    width: 100%;
    height: 8px;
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

/* --- Bookshelf visual --- */
.bookshelf-visual {
    background: #FFFDFA;
    border: 1px solid #EDE5D9;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
    padding: 24px;
    margin-top: 20px;
}
.bookshelf-visual h3 {
    font-size: 1rem;
    font-weight: 700;
    color: #34271F;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.bookshelf-visual h3 i {
    color: #A94319;
}

.shelf-inner {
    background: linear-gradient(180deg, #FBF6EF 0%, #F8F3EC 100%);
    border: 1px solid #EADCCB;
    border-radius: 12px;
    padding: 16px;
    position: relative;
}

.shelf-board {
    height: 10px;
    background: linear-gradient(180deg, #B8A082, #8B7355, #6B5340);
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(107, 83, 64, 0.25);
}

.books-row {
    display: flex;
    align-items: flex-end;
    gap: 4px;
    min-height: 110px;
    padding: 10px 4px;
    flex-wrap: wrap;
}

.book-spine {
    display: inline-block;
    text-decoration: none;
    transition: transform 0.25s ease;
    cursor: pointer;
}
.book-spine:hover {
    transform: translateY(-8px);
}

.book-spine-inner {
    border-radius: 3px 3px 2px 2px;
    box-shadow: 2px 0 8px rgba(0,0,0,0.2),
                inset -1px 0 0 rgba(255,255,255,0.08);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,0.1);
    background-size: cover;
    background-position: center;
    transition: box-shadow 0.25s ease;
}
.book-spine:hover .book-spine-inner {
    box-shadow: 0 10px 25px rgba(169, 67, 25, 0.35),
                inset -1px 0 0 rgba(255,255,255,0.15);
}
.book-spine-title {
    color: rgba(255,255,255,0.95);
    font-size: 0.45rem;
    font-weight: 700;
    writing-mode: vertical-rl;
    text-orientation: mixed;
    letter-spacing: 1px;
    text-shadow: 0 0 8px rgba(0,0,0,0.9);
    padding: 2px;
    text-align: center;
    line-height: 1.2;
}

.empty-spot {
    width: 16px;
    height: 8px;
    background: rgba(169, 67, 25, 0.04);
    border-radius: 2px;
    border: 1px dashed rgba(169, 67, 25, 0.15);
    flex-shrink: 0;
    margin-top: auto;
}

/* --- Shelf stats strip --- */
.shelf-stats-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 16px;
    font-size: 0.75rem;
}
.shelf-stats-strip .pill {
    padding: 4px 12px;
    border-radius: 999px;
    font-weight: 600;
}
.shelf-stats-strip .pill.books {
    background: #F5E9DD;
    color: #A94319;
}
.shelf-stats-strip .pill.spaces {
    background: #F8F3EC;
    color: #927D6D;
}
.shelf-stats-strip .pill.percent {
    background: #E3F1E5;
    color: #287443;
}

/* --- Book grid --- */
.book-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}
@media (min-width: 640px) { .book-grid { grid-template-columns: repeat(4, 1fr); } }
@media (min-width: 768px) { .book-grid { grid-template-columns: repeat(5, 1fr); } }
@media (min-width: 1024px) { .book-grid { grid-template-columns: repeat(6, 1fr); } }
@media (min-width: 1280px) { .book-grid { grid-template-columns: repeat(7, 1fr); } }

.book-card-warm {
    background: #FFFDFA;
    border: 1px solid #EDE5D9;
    border-radius: 10px;
    padding: 8px;
    transition: all 0.25s ease;
    text-decoration: none;
    display: block;
    color: #34271F;
}
.book-card-warm:hover {
    transform: translateY(-3px);
    border-color: #D9A47D;
    box-shadow: 0 8px 22px rgba(169, 67, 25, 0.1);
    text-decoration: none;
    color: #34271F;
}
.book-card-cover {
    aspect-ratio: 2/3;
    background: #F8F3EC;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
}
.book-card-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}
.book-card-warm:hover .book-card-cover img {
    transform: scale(1.05);
}
.book-card-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.book-card-placeholder i {
    font-size: 1.5rem;
    color: rgba(169, 67, 25, 0.2);
}
.book-price-badge {
    position: absolute;
    top: 6px;
    right: 6px;
    font-size: 0.55rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    z-index: 5;
    color: white;
    letter-spacing: 0.02em;
}
.book-price-badge.paid {
    background: rgba(217, 87, 27, 0.92);
}
.book-price-badge.free {
    background: rgba(40, 116, 67, 0.92);
}

.book-card-title {
    font-size: 0.72rem;
    font-weight: 700;
    color: #34271F;
    margin: 8px 0 2px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.3;
}
.book-card-author {
    font-size: 0.65rem;
    color: #927D6D;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.book-card-shelf {
    font-size: 0.6rem;
    color: #A89783;
    margin: 4px 0 0 0;
    display: flex;
    align-items: center;
    gap: 3px;
}
.book-card-shelf i {
    font-size: 0.5rem;
    color: #B94E22;
}

/* --- Empty state --- */
.empty-shelf-state {
    text-align: center;
    padding: 60px 20px;
    color: #927D6D;
    background: #FFFDFA;
    border: 1px solid #EDE5D9;
    border-radius: 16px;
    margin-top: 20px;
}
.empty-shelf-state i {
    font-size: 3.5rem;
    color: rgba(169, 67, 25, 0.15);
    display: block;
    margin-bottom: 12px;
}

/* --- Section title --- */
.section-title-warm {
    font-size: 1.125rem;
    font-weight: 700;
    color: #34271F;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Playfair Display', serif;
}
.section-title-warm i {
    color: #A94319;
    font-size: 1.3rem;
}

/* --- Pagination --- */
.pagination {
    display: flex;
    gap: 4px;
    justify-content: center;
    margin-top: 24px;
}
.pagination span,
.pagination a {
    padding: 6px 12px;
    border-radius: 8px;
    border: 1px solid #EDE5D9;
    background: #FFFDFA;
    color: #34271F;
    text-decoration: none;
    transition: all 0.2s;
    font-size: 0.875rem;
    font-weight: 500;
}
.pagination a:hover {
    border-color: #D9A47D;
    background: #FBF6EF;
    color: #A94319;
}
.pagination .active span {
    background: #D9571B;
    border-color: #D9571B;
    color: white;
    font-weight: 700;
}
</style>

<div class="shelf-detail-bg">

    <div class="px-3 py-4" style="width: 98%; margin: 0 auto;"></div>

        <!-- Back link -->
        <div class="mb-5">
            <a href="{{ route('institution.public.index', $institution->id) }}" class="shelf-back-link">
                <i class="ti ti-arrow-left"></i> Back to Library
            </a>
        </div>

        {{-- ============================================================
             SHELF HEADER
        ============================================================ --}}
        <div class="shelf-header">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <h1 class="shelf-title">{{ $shelf->name }}</h1>
                        @if($shelf->status === 'full')
                            <span class="shelf-status-pill full">🔴 Full</span>
                        @elseif($shelf->status === 'active')
                            <span class="shelf-status-pill active">🟢 Active</span>
                        @else
                            <span class="shelf-status-pill inactive">⚪ Inactive</span>
                        @endif
                    </div>
                    <p class="shelf-meta">
                        <i class="ti ti-hash"></i> Code <strong>{{ $shelf->code }}</strong>
                        @if($shelf->floor)
                            &nbsp;·&nbsp; <i class="ti ti-building-skyscraper"></i> Floor <strong>{{ $shelf->floor }}</strong>
                        @endif
                        @if($shelf->section)
                            &nbsp;·&nbsp; Section <strong>{{ $shelf->section }}</strong>
                        @endif
                    </p>
                    @if($shelf->description)
                        <p class="shelf-meta mt-2">{{ $shelf->description }}</p>
                    @endif
                </div>

                <div class="flex gap-3">
                    <div class="shelf-stat-box">
                        <p class="num">{{ $books->total() }}</p>
                        <p class="lbl">Books</p>
                    </div>
                    <div class="shelf-stat-box">
                        <p class="num accent">{{ $shelf->current_count }}/{{ $shelf->capacity }}</p>
                        <p class="lbl">Capacity</p>
                    </div>
                </div>
            </div>

            {{-- Capacity bar --}}
            @php
                $percentage = $shelf->capacity > 0 ? round(($shelf->current_count / $shelf->capacity) * 100) : 0;
                $barClass = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warn' : '');
            @endphp
            <div class="shelf-progress-wrap">
                <div class="shelf-progress-label">
                    <span>Capacity usage</span>
                    <span>{{ $percentage }}%</span>
                </div>
                <div class="shelf-progress-track">
                    <div class="shelf-progress-fill {{ $barClass }}" style="width: {{ $percentage }}%;"></div>
                </div>
            </div>
        </div>

        {{-- ============================================================
             VISUAL BOOKSHELF
        ============================================================ --}}
        <div class="bookshelf-visual">
            <h3>
                <i class="ti ti-books"></i>
                Shelf View
                <span class="text-xs font-normal text-[#927D6D]">({{ $books->count() }} / {{ $shelf->capacity }} books)</span>
            </h3>

            @if($books->count() > 0)
                @php
                    $spineColors = [
                        'linear-gradient(180deg, #A94319, #7A2E10)',
                        'linear-gradient(180deg, #D9571B, #A94319)',
                        'linear-gradient(180deg, #E27A3F, #C45F22)',
                        'linear-gradient(180deg, #2E6B5C, #1E5245)',
                        'linear-gradient(180deg, #287443, #1F5A33)',
                        'linear-gradient(180deg, #8B7355, #6B5340)',
                        'linear-gradient(180deg, #B94E22, #8B3A1A)',
                        'linear-gradient(180deg, #6F5340, #4A3728)',
                        'linear-gradient(180deg, #C98561, #A86A48)',
                        'linear-gradient(180deg, #D9A47D, #B88358)',
                    ];
                @endphp

                <div class="shelf-inner">
                    <div class="shelf-board"></div>

                    <div class="books-row">
                        @foreach($books as $book)
                            @php
                                $spineColor = $spineColors[array_rand($spineColors)];
                                $spineH = rand(70, 98);
                                $spineW = rand(22, 30);
                            @endphp
                            <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}"
                               class="book-spine"
                               title="{{ $book->title }} — {{ $book->author ?? 'Unknown' }}">
                                <div class="book-spine-inner"
                                     style="height: {{ $spineH }}px; width: {{ $spineW }}px;
                                            background: {{ $book->cover_image ? 'url('.url('media/'.$book->cover_image).') center/cover' : $spineColor }};">
                                    @if(!$book->cover_image)
                                        <span class="book-spine-title">{{ strtoupper(substr($book->title, 0, 4)) }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach

                        @php $emptySpaces = max(0, $shelf->capacity - $books->count()); @endphp
                        @for($i = 0; $i < min($emptySpaces, 20); $i++)
                            <div class="empty-spot"></div>
                        @endfor
                    </div>

                    <div class="shelf-board" style="border-radius: 4px; margin-top: 6px;"></div>
                </div>

                <div class="shelf-stats-strip">
                    <span class="pill books">📚 {{ $books->count() }} books on shelf</span>
                    <span class="pill spaces">📦 {{ $emptySpaces }} spaces available</span>
                    <span class="pill percent">📊 {{ $percentage }}% full</span>
                </div>
            @else
                <div class="empty-shelf-state">
                    <i class="ti ti-books"></i>
                    <p>No books on this shelf yet.</p>
                </div>
            @endif
        </div>

        {{-- ============================================================
             ALL BOOKS GRID
        ============================================================ --}}
        @if($books->count() > 0)
            <div class="mt-8">
                <h2 class="section-title-warm">
                    <i class="ti ti-books"></i>
                    All books on this shelf
                    <span class="text-sm font-normal text-[#927D6D]">({{ $books->total() }})</span>
                </h2>

                <div class="book-grid">
                    @foreach($books as $book)
                        <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}"
                           class="book-card-warm">
                            <div class="book-card-cover">
                                @if($book->cover_image)
                                    <img src="{{ url('media/' . $book->cover_image) }}"
                                         alt="{{ $book->title }}">
                                @else
                                    <div class="book-card-placeholder">
                                        <i class="ti ti-book"></i>
                                    </div>
                                @endif

                                @php
                                    $hasPrice = false;
                                    if ($institution->type === 'bookstore') {
                                        if (isset($book->price) && $book->price > 0) $hasPrice = true;
                                    } elseif (isset($book->is_paid) && $book->is_paid) {
                                        $hasPrice = true;
                                    }
                                @endphp

                                @if($hasPrice)
                                    <span class="book-price-badge paid">Paid</span>
                                @else
                                    <span class="book-price-badge free">Free</span>
                                @endif
                            </div>
                            <p class="book-card-title">{{ Str::limit($book->title, 24) }}</p>
                            <p class="book-card-author">{{ Str::limit($book->author ?? 'Unknown', 18) }}</p>
                            @if($book->shelf_number)
                                <p class="book-card-shelf">
                                    <i class="ti ti-map-pin"></i> {{ $book->shelf_number }}
                                </p>
                            @endif
                        </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $books->appends(request()->query())->links() }}
                </div>
            </div>
        @endif

    </div>
</div>

@endsection