@extends('layouts.library')

@section('title', $institution->name . ' - Library')

@section('content')

<!-- ========================================== -->
<!-- HERO SECTION                               -->
<!-- ========================================== -->
<div class="library-hero">
    <div class="hero-content">
        <div class="flex flex-col items-center text-center gap-3">
            <div>
                <div class="flex items-center justify-center gap-2 mb-2">
                    <i class="ti ti-library text-purple-200 text-2xl"></i>
                    <h1 class="text-2xl md:text-3xl font-bold text-white font-playfair">
                        @if($institution->type === 'bookstore')
                            Welcome to {{ $institution->name }} Bookstore
                        @else
                            Welcome to {{ $institution->name }}
                        @endif
                    </h1>
                </div>
                <p class="text-purple-100/80 text-sm md:text-base mx-auto whitespace-nowrap">
                    @if($institution->type === 'bookstore')
                        {{ $institution->description ?? 'Browse our collection of books available for purchase' }}
                    @else
                        {{ $institution->description ?? 'Explore thousands of books - Find books by category, shelf, or author' }}
                    @endif
                </p>
                @if($location)
                    <p class="text-purple-100/60 text-sm mt-1">
                        <i class="ti ti-map-pin"></i> {{ $location->address ?? $institution->address }}
                        @if($location->city), {{ $location->city }}@endif
                    </p>
                @endif
            </div>
        </div>
        
            <!-- Search + Browse Notes -->
        <div class="mt-6">
            <form method="GET" action="{{ route('institution.public.index', $institution->id) }}" class="flex flex-wrap items-center gap-3">
                {{-- Browse Notes (same destination as profile dropdown) --}}
                <a href="{{ route('institution.notes.index') }}" class="btn-library whitespace-nowrap">
                    <i class="ti ti-file-text"></i> Browse Notes
                </a>

                <div class="flex-1 min-w-[180px]">
                    <input type="text" name="search" placeholder="Search for books..."
                           value="{{ request('search') }}"
                           class="search-bar">
                </div>
                <div>
                    <select name="shelf" class="search-bar">
                        <option value="">All Shelves</option>
                        @foreach($shelves as $shelf)
                            <option value="{{ $shelf->code }}" {{ request('shelf') == $shelf->code ? 'selected' : '' }}>
                                {{ $shelf->code }} - {{ $shelf->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="category" class="search-bar">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-library">
                    <i class="ti ti-search"></i> Search
                </button>
            </form>
        </div>    
    </div>
</div>

<br>
<!-- ========================================== -->
<!-- SHELF LAYOUT - BOOKSHELF RACK              -->
<!-- ========================================== -->
@if($shelves->count() > 0)
    <div id="shelves" class="mb-10">
        <h2 class="section-title">
            <i class="ti ti-layout-grid text-purple-300"></i> Shelf Layout
        </h2>

        <div class="bookshelf-rack">
            @php
                $shelfRows = $shelves->take(12)->chunk(4);
            @endphp

            @foreach($shelfRows as $row)
                <div class="shelf-row">
                    @foreach($row as $shelf)
                        @php
                            $percentage = $shelf->capacity > 0 ? round(($shelf->current_count / $shelf->capacity) * 100) : 0;
                            $shelfBooks = $shelf->relationLoaded('books') ? $shelf->books : collect();
                            $visibleBooks = $shelfBooks->take(8);
                            $overflow = $shelfBooks->count() - $visibleBooks->count();
                        @endphp
                        
                        <div class="shelf-bay" onclick="window.location='{{ route('institution.public.shelf.show', [$institution->id, $shelf->id]) }}'">
                            <div class="shelf-bay-label">
                                <span class="shelf-bay-code">{{ $shelf->code }}</span>
                                <span class="shelf-bay-count">{{ $shelf->books_count ?? 0 }} books</span>
                            </div>
                            <p class="shelf-bay-name">{{ $shelf->name }}</p>

                            <div class="book-spines-container">
                                @forelse($visibleBooks as $book)
                                    <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}"
                                       class="spine-book-cover" title="{{ $book->title }}"
                                       onclick="event.stopPropagation()">
                                        @if($book->cover_image)
                                           <img src="{{ url('media/' . $book->cover_image) }}" 
                                                 alt="{{ $book->title }}"
                                                 class="spine-book-img">
                                        @else
                                            <div class="spine-fallback-cover">
                                                <span>{{ Str::limit($book->title, 8, '') }}</span>
                                            </div>
                                        @endif
                                    </a>
                                @empty
                                    <span class="empty-shelf-text">Empty shelf</span>
                                @endforelse

                                @if($overflow > 0)
                                    <div class="spine-overflow-cover">+{{ $overflow }}</div>
                                @endif
                            </div>

                            <div class="shelf-capacity">
                                <span class="dot"></span>
                                <div class="bar">
                                    <div class="bar-fill" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                            </div>
                            
                            @if($shelf->floor)
                                <p class="text-xs text-white mt-1">
                                    <i class="ti ti-map-pin text-[10px]"></i> {{ $shelf->floor }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
        
        @if($shelves->count() > 12)
            <div class="text-center mt-3">
                <span class="text-sm text-white/30">+ {{ $shelves->count() - 12 }} more shelves</span>
            </div>
        @endif
    </div>
@else
    <div id="shelves" class="mb-10">
        <h2 class="section-title">
            <i class="ti ti-layout-grid text-purple-300"></i> Shelf Layout
        </h2>
        <div class="bookshelf-rack text-center py-12 text-white/30">
            <i class="ti ti-books text-4xl block mb-2 text-purple-400/30"></i>
            No shelves available yet
        </div>
    </div>
@endif

<!-- ========================================== -->
<!-- POPULAR BOOKS & RECENTLY ADDED             -->
<!-- ========================================== -->
@if($popularBooks->count() > 0 || $recentBooks->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">

        {{-- Popular Books --}}
        @if($popularBooks->count() > 0)
            <div id="popular">
                <h2 class="section-title">
                    <i class="ti ti-trending-up text-purple-300"></i> 
                    {{ $institution->type === 'bookstore' ? 'Bestsellers' : 'Popular Books' }}
                </h2>
                <div class="featured-shelf">
                    <div class="featured-books-row">
                        @foreach($popularBooks as $i => $book)
                            <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}" class="featured-book">
                                <div class="featured-book-cover">
                                    <span class="featured-book-rank">{{ $i + 1 }}</span>
                                    @if($institution->type === 'bookstore')
                                        <span class="featured-book-badge paid">TSh {{ number_format($book->price) }}</span>
                                    @else
                                        @if($book->is_paid)
                                            <span class="featured-book-badge paid">TSh {{ number_format($book->price) }}</span>
                                        @else
                                            <span class="featured-book-badge free">FREE</span>
                                        @endif
                                    @endif
                                    @if($book->cover_image)
                                        <img src="{{ url('media/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                    @else
                                        <div class="placeholder-icon">
                                            <i class="ti ti-book text-3xl text-white/60"></i>
                                        </div>
                                    @endif
                                </div>
                                <p class="featured-book-title">{{ $book->title }}</p>
                                <p class="featured-book-author">{{ $book->author ?? 'Unknown' }}</p>
                                <p class="featured-book-meta">
                                    <i class="ti ti-eye"></i> {{ number_format($book->views_count ?? 0) }} views
                                </p>
                            </a>
                        @endforeach
                    </div>
                    <div class="featured-shelf-beam"></div>
                </div>
            </div>
        @endif

        {{-- Recently Added --}}
        @if($recentBooks->count() > 0)
            <div id="recent">
                <h2 class="section-title">
                    <i class="ti ti-clock text-purple-300"></i> New Arrivals
                </h2>
                <div class="featured-shelf">
                    <div class="featured-books-row">
                        @foreach($recentBooks as $book)
                            <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}" class="featured-book">
                                <div class="featured-book-cover">
                                    @if($institution->type === 'bookstore')
                                        <span class="featured-book-badge paid">TSh {{ number_format($book->price) }}</span>
                                    @else
                                        @if($book->is_paid)
                                            <span class="featured-book-badge paid">TSh {{ number_format($book->price) }}</span>
                                        @else
                                            <span class="featured-book-badge free">FREE</span>
                                        @endif
                                    @endif
                                    @if($book->cover_image)
                                        <img src="{{ url('media/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                    @else
                                        <div class="placeholder-icon">
                                            <i class="ti ti-book text-3xl text-white/60"></i>
                                        </div>
                                    @endif
                                </div>
                                <p class="featured-book-title">{{ $book->title }}</p>
                                <p class="featured-book-author">{{ $book->author ?? 'Unknown' }}</p>
                                <p class="featured-book-meta muted">
                                    <i class="ti ti-calendar"></i> {{ $book->created_at->diffForHumans() }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                    <div class="featured-shelf-beam"></div>
                </div>
            </div>
        @endif
    </div>
@endif

<!-- ========================================== -->
<!-- LIBRARY LOCATION                           -->
<!-- ========================================== -->
@if($location || $institution->address)
    <div class="library-card p-4 mt-8">
        <h3 class="font-semibold text-white flex items-center gap-2">
            <i class="ti ti-map-pin text-purple-400"></i> 
            @if($institution->type === 'bookstore')
                Bookstore Location
            @else
                Library Location
            @endif
        </h3>
        <p class="text-white text-sm mt-1">
            {{ $institution->address ?? 'Address not specified' }}
            @if($institution->city), {{ $institution->city }}@endif
            @if($institution->region), {{ $institution->region }}@endif
        </p>
        <div class="flex flex-wrap gap-4 mt-2 text-sm text-white/40">
            @if($institution->phone)
                <span><i class="ti ti-phone"></i> {{ $institution->phone }}</span>
            @endif
            @if($institution->email)
                <span><i class="ti ti-mail"></i> {{ $institution->email }}</span>
            @endif
        </div>
    </div>
@endif

<!-- ========================================== -->
<!-- STYLES - FORCE BOOK SPINES VISIBLE        -->
<!-- ========================================== -->
<style>
/* Force book spines to be visible */
.shelf-bay .book-spines-container {
    min-height: 100px !important;
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: flex-end !important;
    gap: 4px !important;
    padding: 4px 2px !important;
    overflow: visible !important;
}

.shelf-bay .spine-book-cover {
    display: block !important;
    flex: 0 0 20px !important;
    min-width: 20px !important;
    height: 120px !important;
    border-radius: 2px 2px 0 0 !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    overflow: hidden !important;
    position: relative !important;
}

.shelf-bay .spine-book-cover img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
}

.shelf-bay .spine-fallback-cover {
    width: 100% !important;
    height: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: linear-gradient(135deg, #7c3aed, #4f46e5) !important;
}

.shelf-bay .spine-fallback-cover span {
    color: white !important;
    font-size: 8px !important;
    writing-mode: vertical-rl !important;
    text-orientation: mixed !important;
    font-weight: 700 !important;
}

.shelf-bay .empty-shelf-text {
    color: rgba(255,255,255,0.2) !important;
    font-size: 0.6rem !important;
    align-self: center !important;
    padding-bottom: 10px !important;
    font-weight: 500 !important;
}

/* Add color variation for book spines without covers */
.shelf-bay .spine-book-cover:nth-child(6n+1) { background: linear-gradient(135deg, #7c3aed, #4f46e5) !important; }
.shelf-bay .spine-book-cover:nth-child(6n+2) { background: linear-gradient(135deg, #dc2626, #b91c1c) !important; }
.shelf-bay .spine-book-cover:nth-child(6n+3) { background: linear-gradient(135deg, #059669, #047857) !important; }
.shelf-bay .spine-book-cover:nth-child(6n+4) { background: linear-gradient(135deg, #d97706, #b45309) !important; }
.shelf-bay .spine-book-cover:nth-child(6n+5) { background: linear-gradient(135deg, #2563eb, #1d4ed8) !important; }
.shelf-bay .spine-book-cover:nth-child(6n+6) { background: linear-gradient(135deg, #7c3aed, #4f46e5) !important; }

/* Responsive */
@media (max-width: 640px) {
    .shelf-bay .spine-book-cover {
        height: 80px !important;
        min-width: 14px !important;
        flex: 0 0 14px !important;
    }
    .shelf-bay .book-spines-container {
        min-height: 70px !important;
    }

    /* ════════════════════════════════════════════════════════════
       MOBILE-ONLY FIXES
       ════════════════════════════════════════════════════════════ */
    
    /* 1. Fix Heading Text Cutting & Padding */
    .library-hero .hero-content { padding: 20px 16px !important; }
    .library-hero h1 { font-size: 1.3rem !important; line-height: 1.2 !important; margin-bottom: 8px !important; }
    .library-hero p { font-size: 0.8rem !important; white-space: normal !important; }

    /* 2. The Layout Grid: Precise Flex distribution */
    .library-hero form {
        display: grid !important;
        /* Search bar gets 1.5x space, Shelves 1x, Categories 1.2x, Button fixed at 36px */
        grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 1.2fr) 36px !important;
        gap: 6px !important;
        align-items: center !important;
        width: 100% !important;
    }

    /* Row 1: Browse Notes spans all columns */
    .library-hero form > a.btn-library { 
        grid-column: 1 / -1 !important;
        width: 100% !important;
        display: flex !important;
        justify-content: center !important;
        padding: 10px !important;
        font-size: 0.85rem !important;
        margin-bottom: 2px !important;
    }

    /* Row 2, Item 1: Search Input */
    .library-hero form > .flex-1 { 
        width: 100% !important;
        min-width: 0 !important; 
        position: relative !important;
    }
    
    .library-hero form input.search-bar { 
        padding: 8px 6px 8px 26px !important; 
        font-size: 0.72rem !important;
        width: 100% !important;
        height: 36px !important;
        border-radius: 8px !important;
        color: #111827 !important;
    }

    /* Darken the placeholder text */
    .library-hero form input.search-bar::placeholder {
        color: #4b5563 !important; /* Dark gray, very visible */
        opacity: 1 !important;
    }
    
    /* Magnifying glass icon inside input */
    .library-hero form > .flex-1::before {
        content: '\ea96'; 
        font-family: 'tabler-icons' !important;
        position: absolute;
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
        color: #4b5563 !important; 
        font-size: 0.9rem;
        pointer-events: none;
    }

    /* Row 2, Items 2 & 3: Dropdowns */
    .library-hero form > div:has(select) { 
        width: 100% !important; 
        min-width: 0 !important; /* Forces the wrapper to allow shrinking */
    }
    
    .library-hero form select.search-bar {
        width: 100% !important;
        padding: 8px 16px 8px 6px !important;
        font-size: 0.68rem !important; 
        height: 36px !important;
        border-radius: 8px !important;
        text-overflow: ellipsis !important; /* Adds "..." if text is too long */
        white-space: nowrap !important;
        overflow: hidden !important;
        background-position: right 4px center !important; 
        color: #111827 !important;
    }

    /* Row 2, Item 4: Search Button */
    .library-hero form > button.btn-library { 
        width: 36px !important; 
        height: 36px !important;
        padding: 0 !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        border-radius: 8px !important;
    }
    .library-hero form > button.btn-library { font-size: 0 !important; }
    .library-hero form > button.btn-library i { font-size: 1rem !important; margin: 0 !important; }

    /* 3. Make Profile Dropdown clickable and obvious on Mobile */
    #profile-dropdown {
        position: absolute !important;
        top: 100% !important;
        right: 0 !important;
        width: 280px !important;
        margin-top: 10px !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2) !important;
        border: 2px solid rgba(234, 88, 12, 0.2) !important;
    }
    .mobile-menu-btn {
        padding: 8px !important;
        border-radius: 8px !important;
        background: rgba(249, 115, 22, 0.1) !important;
        color: #EA580C !important;
    }

    /* 4. Shrink shelf rack padding */
    .bookshelf-rack { padding: 16px 10px 8px !important; }
    .shelf-bay { padding: 0 6px 8px !important; height: 220px !important; }
    .shelf-bay-code { font-size: 0.85rem !important; }
    .shelf-bay-name { font-size: 0.65rem !important; }
    .shelf-bay-count { font-size: 0.55rem !important; }
    
    .section-title { font-size: 1.05rem !important; margin-bottom: 0.75rem !important; }
}
</style>

@endsection