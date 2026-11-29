@extends('layouts.library')

@section('title', $book->title . ' - ' . $institution->name)

@section('content')

<style>
/* ==========================================
   JLIBRARY — WARM EDITORIAL BOOK PAGE
========================================== */

.book-detail-bg {
    background: #f8f8f7;
    min-height: 100vh;
    color: #34271F;
}

/* --- Institution banner --- */
.institution-banner {
    background: linear-gradient(120deg, #A94319 0%, #D9571B 60%, #E27A3F 100%);
    color: #fff;
    border-bottom: 4px solid #E8DED0;
    position: relative;
    overflow: hidden;
}
.institution-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 100% 0%, rgba(255,255,255,0.10), transparent 60%);
    pointer-events: none;
}
.institution-banner-inner {
    max-width: 1200px;
    margin: auto;
    padding: 22px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    position: relative;
    z-index: 1;
}
.institution-name {
    font-size: 1.2rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    display: flex;
    align-items: center;
    gap: 10px;
}
.institution-subtitle {
    color: #F5D9C6;
    font-size: 0.85rem;
    margin-top: 4px;
    letter-spacing: 0.02em;
}

/* --- Book showcase --- */
.book-showcase {
    padding: 12px 0 12px;
}
.book-showcase-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2.5rem;
    align-items: center;
}
@media (min-width: 768px) {
    .book-showcase-grid {
        grid-template-columns: 58% 1fr;
        gap: 2rem;
    }
}

/* --- Cover --- */
.book-cover {
    width: 100%;
    max-width: 640px;
    height: 480px;
    border-radius: 16px;
    overflow: hidden;
    background: #b8b2ab;
    box-shadow: 0 22px 45px rgba(65, 39, 23, 0.20), 0 3px 6px rgba(65, 39, 23, 0.08);
    border: 1px solid #E8DED0;
    transition: transform 0.3s ease;
    margin: 0 auto;
}
@media (min-width: 768px) {
    .book-cover { margin: 0; }
}
.book-cover:hover { transform: translateY(-3px); }
.book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.book-title {
    color: #34271F;
    font-size: clamp(2rem, 3.6vw, 2.75rem);
    font-weight: 800;
    line-height: 1.14;
    letter-spacing: -0.02em;
}
.book-author {
    color: #7A6151;
    font-size: 1rem;
}

/* --- Editorial card --- */
.glass-card {
    background: #FFFDFA;
    border: 1px solid #EDE5D9;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
    position: relative;
    overflow: hidden;
}

/* --- Section icon --- */
.section-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F5EEE5;
    border: 1px solid #EAE0D3;
    color: #A94319;
    flex-shrink: 0;
}

/* --- Buttons --- */
.btn-primary-glass,
.btn-amber-glass {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 22px;
    border-radius: 10px;
    background: #D9571B;
    color: #fff;
    border: 1px solid #D9571B;
    font-weight: 700;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.btn-primary-glass:hover,
.btn-amber-glass:hover {
    background: #A94319;
    border-color: #A94319;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(169, 67, 25, 0.25);
}

.btn-secondary-glass {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 22px;
    border-radius: 10px;
    background: #F5E9DD;
    color: #A94319;
    border: 1px solid #E8DCCE;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.btn-secondary-glass:hover {
    background: #F3ECE2;
    border-color: #D9A47D;
    color: #7A2E10;
    transform: translateY(-1px);
}

.btn-share {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 22px;
    border-radius: 10px;
    background: #E8F0EE;
    color: #2E6B5C;
    border: 1px solid #C7DED8;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.btn-share:hover {
    background: #D9E8E4;
    border-color: #A9CEC5;
    color: #1E5245;
    transform: translateY(-1px);
}

.btn-signup {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 22px;
    border-radius: 10px;
    background: #E3F1E5;
    color: #287443;
    border: 1px solid #B9DCC0;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.btn-signup:hover {
    background: #D2E8D5;
    border-color: #9AC9A4;
    color: #1F5A33;
    transform: translateY(-1px);
}

/* --- Metadata tile --- */
.book-detail-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    border-radius: 11px;
    background: #F8F3EC;
    border: 1px solid #EDE5D9;
    transition: background 0.2s ease;
}
.book-detail-item:hover { background: #F3ECE2; }

/* --- Panels --- */
.purchase-card {
    background: #FBF6EF;
    border: 1px solid #EADCCB;
    border-radius: 16px;
    box-shadow: 0 5px 16px rgba(67, 44, 28, 0.05);
}

.borrow-card {
    background: #FFFDFA;
    border: 1px solid #D9E8E4;
    border-radius: 16px;
    box-shadow: 0 5px 16px rgba(46, 107, 92, 0.06);
}

.review-card {
    background: #FFFDFA;
    border: 1px solid #EDE5D9;
    border-radius: 12px;
}

/* --- Rating star --- */
.rating-star { cursor: pointer; transition: transform 0.15s ease; }
.rating-star:hover { transform: scale(1.15); }
.rating-star.active i { color: #D97706 !important; }

/* --- Modal --- */
.modal-warm {
    background: #FFFDFA;
    border: 1px solid #EDE5D9;
    animation: modalPop 0.18s ease-out;
}
.modal-warm-header {
    background: linear-gradient(120deg, #A94319, #D9571B);
    color: #fff;
}

@keyframes modalPop {
    from { opacity: 0; transform: scale(0.96); }
    to   { opacity: 1; transform: scale(1); }
}

/* --- Responsive --- */
@media (max-width: 767px) {
    .book-showcase { padding: 32px 0 24px; }
    .book-cover { max-width: 320px; height: 400px; }
    .institution-banner-inner { padding: 18px 16px; flex-wrap: wrap; }
    .institution-name { font-size: 1.05rem; }
}
</style>

<div class="book-detail-bg">

    {{-- ============================================================
         INSTITUTION BRANDING BANNER
    ============================================================ --}}
    <div class="institution-banner">
        <div class="institution-banner-inner">
            <div>
                <div class="institution-name">
                    <i class="ti ti-building-community"></i>
                    {{ $institution->name }}
                </div>
                <p class="institution-subtitle">
                    Digital Library · Books and Knowledge
                </p>
            </div>
            <a href="{{ route('institution.public.index', $institution->id) }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-white px-4 py-2 rounded-lg
                      bg-white/15 border-2 border-white/40 backdrop-blur-sm
                      hover:bg-white/25 hover:border-white/70 hover:-translate-y-0.5
                      transition-all duration-200 shadow-lg shadow-black/10">
                <i class="ti ti-arrow-left text-base"></i> Back to Library
            </a>
        </div>
    </div>

    {{-- ============================================================
         BOOK SHOWCASE
    ============================================================ --}}
    <div class="book-showcase">
        <div class="max-w-6xl mx-auto px-3">
            <div class="book-showcase-grid">

                {{-- Wide cover --}}
                <div class="flex justify-center md:justify-start">
                    <div class="book-cover">
                        @if($book->cover_image)
                            <img src="{{ url('media/' . $book->cover_image) }}" alt="{{ $book->title }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="ti ti-book text-7xl text-[#B77B55]"></i>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <div class="text-center md:text-left">

                    <div class="flex flex-wrap gap-2 justify-center md:justify-start mb-4">
                        @if($book->is_paid)
                            <span class="bg-[#F5E9DD] text-[#A94319] px-3 py-1 rounded-full text-xs font-bold">
                                TSh {{ number_format($book->price) }}
                            </span>
                        @else
                            <span class="bg-[#E3F1E5] text-[#287443] px-3 py-1 rounded-full text-xs font-bold">
                                FREE
                            </span>
                        @endif
                        @if($book->category)
                            <span class="bg-white border border-[#E8DED0] text-[#6F5340] px-3 py-1 rounded-full text-xs">
                                {{ $book->category }}
                            </span>
                        @endif
                        @if($book->total_pages)
                            <span class="bg-white border border-[#E8DED0] text-[#6F5340] px-3 py-1 rounded-full text-xs">
                                {{ $book->total_pages }} pages
                            </span>
                        @endif
                        @if($book->isBorrowed())
                            <span class="bg-[#F5E9DD] text-[#A94319] px-3 py-1 rounded-full text-xs font-semibold border border-[#E8DCCE]">
                                📖 On loan
                            </span>
                        @elseif($canBorrow)
                            <span class="bg-[#E3F1E5] text-[#287443] px-3 py-1 rounded-full text-xs font-semibold border border-[#B9DCC0]">
                                ✓ Available to borrow
                            </span>
                        @endif
                    </div>

                    <h1 class="book-title font-playfair mb-3">{{ $book->title }}</h1>

                    <p class="book-author mb-5">
                        By <span class="font-bold text-[#49362A]">{{ $book->author ?? 'Unknown' }}</span>
                    </p>

                    <div class="flex items-center gap-2 justify-center md:justify-start mb-6">
                        <div class="flex gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti ti-star-filled {{ $i <= round($book->averageRating()) ? 'text-amber-500' : 'text-[#D3C6B6]' }} text-lg"></i>
                            @endfor
                        </div>
                        <span class="text-[#49362A] font-bold">{{ number_format($book->averageRating(), 1) }}</span>
                        <span class="text-[#8B7561] text-sm">({{ $book->ratingCount() }} ratings)</span>
                    </div>

                    <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                        @auth
                            @if($hasAccess ?? false)
                                <a href="{{ route('institution.public.read', [$institution->id, $book->id]) }}" class="btn-primary-glass">
                                    <i class="ti ti-book-open"></i> Read Now
                                </a>
                                <a href="{{ route('institution.public.download', [$institution->id, $book->id]) }}" class="btn-secondary-glass">
                                    <i class="ti ti-download"></i> Download PDF
                                </a>
                            @elseif($book->is_paid)
                                <button onclick="showPurchaseModal({{ $book->id }}, {{ (float) $book->price }}, @js($book->title))" class="btn-primary-glass">
                                    <i class="ti ti-shopping-cart"></i> Purchase — TSh {{ number_format($book->price) }}
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary-glass">
                                    <i class="ti ti-login"></i> Login to Read
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-primary-glass">
                                <i class="ti ti-login"></i> Login to Read
                            </a>
                            <a href="{{ route('register') }}" class="btn-signup">
                                <i class="ti ti-user-plus"></i> Sign Up Free
                            </a>
                        @endauth

                        <button onclick="shareBook()" class="btn-share">
                            <i class="ti ti-share"></i> Share
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         BODY
    ============================================================ --}}
    <div class="max-w-6xl mx-auto px-4 pb-12 pt-1">
        <div class="grid lg:grid-cols-[1fr_320px] gap-6 items-start">

            {{-- MAIN COLUMN --}}
            <div class="space-y-6">

                {{-- Description --}}
                <section class="glass-card p-6">
                    <header class="flex items-center gap-3 mb-4">
                        <div class="section-icon">
                            <i class="ti ti-align-left text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-[#34271F]">About this book</h2>
                            <p class="text-xs text-[#927D6D]">Summary and description</p>
                        </div>
                    </header>
                    <p class="text-[#655348] leading-8 whitespace-pre-line">
                        {{ $book->description ?? 'No description available for this book.' }}
                    </p>
                </section>

                {{-- Book details --}}
                <section class="glass-card p-6">
                    <header class="flex items-center gap-3 mb-5">
                        <div class="section-icon">
                            <i class="ti ti-info-circle text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-[#34271F]">Book information</h2>
                            <p class="text-xs text-[#927D6D]">Specifications and metadata</p>
                        </div>
                    </header>

                    @php
                        $details = array_filter([
                            ['icon' => 'ti-user',        'label' => 'Author',    'value' => $book->author],
                            ['icon' => 'ti-category',    'label' => 'Category',  'value' => $book->category],
                            ['icon' => 'ti-file-text',   'label' => 'Pages',     'value' => $book->total_pages],
                            ['icon' => 'ti-hash',        'label' => 'ISBN',      'value' => $book->isbn ?? null],
                            ['icon' => 'ti-layout-grid', 'label' => 'Shelf',     'value' => $book->shelf_number],
                            ['icon' => 'ti-calendar',    'label' => 'Year',      'value' => $book->publication_year ?? null],
                            ['icon' => 'ti-building',    'label' => 'Publisher', 'value' => $book->publisher ?? null],
                            ['icon' => 'ti-language',    'label' => 'Language',  'value' => $book->language ?? null],
                        ], fn($d) => !is_null($d['value']) && $d['value'] !== '');
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($details as $d)
                            <div class="book-detail-item">
                                <div class="w-9 h-9 rounded-lg bg-[#F5EEE5] flex items-center justify-center shrink-0 text-[#B94E22]">
                                    <i class="ti {{ $d['icon'] }} text-sm"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-[#927D6D]">{{ $d['label'] }}</p>
                                    <p class="text-[#34271F] font-semibold text-sm truncate">{{ $d['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Reviews --}}
                <section class="glass-card p-6">
                    <header class="flex items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="section-icon">
                                <i class="ti ti-message-circle-2 text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-[#34271F]">Reader reviews</h2>
                                <p class="text-xs text-[#927D6D]">{{ $book->reviews()->count() }} total</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#F5E9DD] border border-[#E8DCCE]">
                            <i class="ti ti-star-filled text-amber-500 text-sm"></i>
                            <span class="text-[#A94319] font-bold text-sm">{{ number_format($book->averageRating(), 1) }}</span>
                        </div>
                    </header>

                    @auth
                        @if(!$book->hasUserReviewed())
                            <div class="bg-[#F8F3EC] rounded-xl p-5 mb-5 border border-[#EDE5D9]">
                                <p class="text-sm font-semibold text-[#34271F] mb-3">Write your review</p>
                                <form action="{{ route('books.review', ['book' => $book->id]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <div class="flex items-center gap-1.5 mb-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            <button type="button" data-star="{{ $i }}" class="rating-star text-3xl leading-none">
                                                <i class="ti ti-star text-[#C9B8A6]"></i>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="rating-input" value="">
                                    <textarea name="review" rows="3" placeholder="What did you think?"
                                              class="w-full bg-white border border-[#E8DED0] rounded-xl px-4 py-3 text-[#34271F] placeholder-[#A89783] text-sm focus:outline-none focus:border-[#D9571B] focus:ring-2 focus:ring-[#D9571B]/15 transition"></textarea>
                                    <button type="submit" class="btn-primary-glass mt-3 text-sm">
                                        <i class="ti ti-send"></i> Post Review
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="bg-[#E3F1E5] border border-[#B9DCC0] rounded-xl p-4 mb-5 flex items-center justify-between flex-wrap gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#C7E5CC] flex items-center justify-center">
                                        <i class="ti ti-check text-[#287443]"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#34271F]">You reviewed this book</p>
                                        <div class="flex items-center gap-0.5 mt-0.5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="ti ti-star-filled {{ $i <= $book->userRating() ? 'text-amber-500' : 'text-[#C9B8A6]' }} text-xs"></i>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <form action="{{ route('books.review.delete', $book) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete your review?')"
                                            class="text-xs text-[#A94319] hover:text-[#7A2E10] inline-flex items-center gap-1 transition font-semibold">
                                        <i class="ti ti-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth

                    <div class="space-y-3">
                        @forelse($book->reviews()->with('user')->latest()->take(10)->get() as $review)
                            <article class="review-card p-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#D9571B] to-[#A94319] flex items-center justify-center shrink-0 text-white font-bold text-sm">
                                        {{ strtoupper(substr($review->user->full_name ?? $review->user->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2 flex-wrap">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-[#34271F] truncate">
                                                    {{ $review->user->full_name ?? $review->user->name ?? 'Anonymous' }}
                                                </p>
                                                <p class="text-xs text-[#927D6D]">{{ $review->created_at->diffForHumans() }}</p>
                                            </div>
                                            @if($review->rating)
                                                <div class="flex items-center gap-0.5 shrink-0">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="ti ti-star-filled {{ $i <= $review->rating ? 'text-amber-500' : 'text-[#D3C6B6]' }} text-xs"></i>
                                                    @endfor
                                                </div>
                                            @endif
                                        </div>
                                        @if($review->review)
                                            <p class="text-[#655348] text-sm mt-2 leading-relaxed">{{ $review->review }}</p>
                                        @endif
                                        <button onclick="toggleHelpful({{ $review->id }}, this)"
                                                class="mt-2 text-[#927D6D] hover:text-[#B94E22] transition text-xs inline-flex items-center gap-1.5">
                                            <i class="ti ti-thumb-up"></i>
                                            Helpful <span class="helpful-count-{{ $review->id }}">({{ $review->helpful_count ?? 0 }})</span>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="text-center text-[#927D6D] py-10">
                                <i class="ti ti-message-circle-2 text-5xl block mb-3 opacity-30"></i>
                                <p class="text-sm">No reviews yet. Be the first!</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- SIDEBAR --}}
            <aside class="space-y-4 lg:sticky lg:top-24">

                @if(isset($progress) && $progress && $progress->progress_percent > 0)
                    <div class="glass-card p-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs uppercase tracking-wider text-[#A94319] font-bold">Reading progress</span>
                            <span class="text-sm font-bold text-[#A94319]">{{ $progress->progress_percent }}%</span>
                        </div>
                        <div class="w-full bg-[#EDE5D9] rounded-full h-2 overflow-hidden">
                            <div class="bg-gradient-to-r from-[#D9571B] to-[#A94319] h-full rounded-full"
                                 style="width: {{ $progress->progress_percent }}%"></div>
                        </div>
                        @if($progress->status === 'completed')
                            <p class="mt-2 text-xs text-[#287443] flex items-center gap-1 font-medium">
                                <i class="ti ti-certificate"></i> Completed
                            </p>
                        @endif
                    </div>
                @endif

                @if(!($hasAccess ?? false) && $book->is_paid)
                    <div class="purchase-card p-5">
                        <p class="text-xs uppercase tracking-wider text-[#A94319] font-bold mb-2">Unlock full access</p>
                        <p class="text-3xl font-extrabold text-[#34271F] mb-1">TSh {{ number_format($book->price) }}</p>
                        <p class="text-sm text-[#907D6D] mb-4">Lifetime access · PDF download</p>
                        <button onclick="showPurchaseModal({{ $book->id }}, {{ (float) $book->price }}, @js($book->title))" class="btn-primary-glass w-full">
                            <i class="ti ti-shopping-cart"></i> Purchase Now
                        </button>
                    </div>
                @endif

                {{-- ============================================================
                     BORROW CARD
                ============================================================ --}}
                @auth
                    @if($hasActiveBorrowing)
                        {{-- User already has this book --}}
                        <div class="borrow-card p-5" style="border-color: #B9DCC0;">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 rounded-full bg-[#C7E5CC] flex items-center justify-center shrink-0">
                                    <i class="ti ti-book-2 text-[#287443] text-sm"></i>
                                </div>
                                <p class="text-xs uppercase tracking-wider text-[#287443] font-bold">Currently Borrowed</p>
                            </div>
                            <p class="text-sm text-[#655348] mb-3">You have this book on loan.</p>
                            <a href="{{ route('my.borrowings') }}"
                               class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-[#E3F1E5] text-[#287443] border border-[#B9DCC0] hover:bg-[#D2E8D5] font-semibold text-sm transition">
                                <i class="ti ti-list"></i> View My Borrowings
                            </a>
                        </div>

                    @elseif($hasPendingRequest)
                        {{-- User has a pending request --}}
                        <div class="glass-card p-5" style="border-color: #E8DCCE;">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 rounded-full bg-[#F5E9DD] flex items-center justify-center shrink-0">
                                    <i class="ti ti-clock text-[#A94319] text-sm"></i>
                                </div>
                                <p class="text-xs uppercase tracking-wider text-[#A94319] font-bold">Request Pending</p>
                            </div>
                            <p class="text-sm text-[#655348]">Your borrow request is waiting for librarian approval.</p>
                        </div>

                    @elseif($canBorrow)
                        {{-- Book is available to borrow --}}
                        <div class="borrow-card p-5">
                            <p class="text-xs uppercase tracking-wider text-[#2E6B5C] font-bold mb-2">Borrow this book</p>
                            <p class="text-sm text-[#49362A] font-semibold mb-1">Available now</p>
                            <p class="text-xs text-[#806553] mb-4">
                                Request to borrow for a limited period. Librarian approval required.
                            </p>
                            <a href="{{ route('borrow.request.form', [$book->id, $institution->id]) }}"
                               class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-[#2E6B5C] text-white border border-[#2E6B5C] hover:bg-[#1E5245] hover:-translate-y-0.5 font-semibold text-sm transition shadow-md shadow-[#2E6B5C]/20">
                                <i class="ti ti-book-plus"></i> Request to Borrow
                            </a>
                        </div>

                    @elseif($book->isBorrowed())
                        {{-- Someone else has it --}}
                        <div class="glass-card p-5">
                            <p class="text-xs uppercase tracking-wider text-[#927D6D] font-bold mb-2">Currently on loan</p>
                            <p class="text-sm text-[#655348]">This book is currently borrowed by another reader.</p>
                            <p class="text-xs text-[#927D6D] mt-2">Check back later or purchase the softcopy for instant access.</p>
                        </div>
                    @endif
                @else
                    {{-- Guest --}}
                    @if($canBorrow || $book->isBorrowed())
                        <div class="borrow-card p-5">
                            <p class="text-xs uppercase tracking-wider text-[#2E6B5C] font-bold mb-2">Borrow this book</p>
                            <p class="text-sm text-[#655348] mb-3">
                                Log in to request this book from the library.
                            </p>
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-[#F5E9DD] text-[#A94319] border border-[#E8DCCE] hover:bg-[#F3ECE2] font-semibold text-sm transition">
                                <i class="ti ti-login"></i> Login to Borrow
                            </a>
                        </div>
                    @endif
                @endauth

                <div class="glass-card p-5">
                    <p class="text-xs uppercase tracking-wider text-[#B94E22] font-bold mb-2">Published by</p>
                    <p class="text-[#34271F] font-bold text-base mb-1">{{ $institution->name }}</p>
                    @if($institution->city)
                        <p class="text-[#927D6D] text-sm flex items-center gap-1">
                            <i class="ti ti-map-pin text-xs"></i>
                            {{ $institution->city }}@if($institution->region), {{ $institution->region }}@endif
                        </p>
                    @endif
                    <a href="{{ route('institution.public.index', $institution->id) }}"
                       class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg bg-[#F5E9DD] text-[#A94319] border border-[#E8DCCE] hover:bg-[#F3ECE2] hover:text-[#7A2E10] transition">
                        <i class="ti ti-arrow-right"></i> Browse library
                    </a>
                </div>

                <div class="glass-card p-5">
                    <p class="text-xs uppercase tracking-wider text-[#B94E22] font-bold mb-3">Quick stats</p>
                    <div class="space-y-2.5 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-[#806553] flex items-center gap-2">
                                <i class="ti ti-eye text-[#B94E22]"></i> Views
                            </span>
                            <span class="text-[#34271F] font-semibold">{{ number_format($book->views_count ?? 0) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#806553] flex items-center gap-2">
                                <i class="ti ti-download text-[#B94E22]"></i> Downloads
                            </span>
                            <span class="text-[#34271F] font-semibold">{{ number_format($book->downloads ?? 0) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#806553] flex items-center gap-2">
                                <i class="ti ti-star-filled text-amber-500"></i> Rating
                            </span>
                            <span class="text-[#34271F] font-semibold">{{ number_format($book->averageRating(), 1) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#806553] flex items-center gap-2">
                                <i class="ti ti-message-circle text-[#B94E22]"></i> Reviews
                            </span>
                            <span class="text-[#34271F] font-semibold">{{ $book->reviews()->count() }}</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

{{-- ============================================================
     PURCHASE MODAL
============================================================ --}}
<div id="purchaseModal" class="fixed inset-0 bg-black/60 hidden items-start justify-center z-50 p-4 overflow-y-auto">
    <div class="modal-warm rounded-2xl max-w-lg w-full mx-auto my-8 overflow-hidden shadow-2xl">
        <div class="modal-warm-header px-6 py-4 sticky top-0 z-10">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Complete Purchase</h3>
                <button onclick="closePurchaseModal()" class="text-white/85 hover:text-white transition">
                    <i class="ti ti-x text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6" id="purchaseModalContent">
            <div class="text-center py-8">
                <i class="ti ti-loader-2 animate-spin text-3xl text-[#D9571B]"></i>
                <p class="text-[#927D6D] mt-2 text-sm">Loading…</p>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     SUCCESS MODAL
============================================================ --}}
<div id="successModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="modal-warm rounded-2xl max-w-md w-full mx-auto overflow-hidden shadow-2xl text-center">
        <div class="p-6">
            <div class="w-20 h-20 bg-[#E3F1E5] rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ti ti-circle-check text-4xl text-[#287443]"></i>
            </div>
            <h3 class="text-2xl font-bold text-[#34271F] mb-2">Purchase complete</h3>
            <p class="text-[#806553] mb-5 text-sm">The book has been added to your library.</p>
            <div class="flex gap-3">
                <button onclick="closeSuccessAndRead()" class="btn-primary-glass flex-1">
                    <i class="ti ti-book-open"></i> Read Now
                </button>
                <button onclick="closeSuccessAndDownload()" class="btn-secondary-glass flex-1">
                    <i class="ti ti-download"></i> Download
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
/* ==========================================
   STAR RATING
========================================== */
document.querySelectorAll('.rating-star').forEach(btn => {
    btn.addEventListener('click', () => {
        const val = parseInt(btn.dataset.star, 10);
        const input = document.getElementById('rating-input');
        if (input) input.value = val;
        document.querySelectorAll('.rating-star').forEach(b => {
            const i = parseInt(b.dataset.star, 10);
            const icon = b.querySelector('i');
            icon.className = i <= val ? 'ti ti-star-filled text-amber-500' : 'ti ti-star text-[#C9B8A6]';
            b.classList.toggle('active', i <= val);
        });
    });
});

/* ==========================================
   HELPFUL
========================================== */
function toggleHelpful(reviewId, button) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrfToken) return;
    button.disabled = true;
    fetch(`/reviews/${reviewId}/helpful`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const c = document.querySelector('.helpful-count-' + reviewId);
            if (c) c.textContent = `(${data.helpful_count})`;
            button.classList.toggle('text-[#B94E22]', data.liked);
        }
    })
    .catch(() => {})
    .finally(() => { button.disabled = false; });
}

/* ==========================================
   SHARE
========================================== */
function shareBook() {
    if (navigator.share) {
        navigator.share({
            title: @js($book->title),
            text: 'Check out this book: ' + @js($book->title) + ' by ' + @js($book->author ?? 'Unknown'),
            url: window.location.href
        }).catch(() => {});
    } else {
        navigator.clipboard.writeText(window.location.href).then(() => alert('Link copied!'));
    }
}

/* ==========================================
   PURCHASE
========================================== */
let currentBook = null;

function csrf() { return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''; }
function escapeHtml(t) { const d = document.createElement('div'); d.textContent = t ?? ''; return d.innerHTML; }

function showPurchaseModal(bookId, bookPrice, bookTitle) {
    currentBook = { id: bookId, price: parseFloat(bookPrice) || 0, title: bookTitle };
    const modal = document.getElementById('purchaseModal');
    const content = document.getElementById('purchaseModalContent');
    modal.classList.remove('hidden'); modal.classList.add('flex');
    content.innerHTML = `
        <div class="text-center py-8">
            <i class="ti ti-loader-2 animate-spin text-3xl text-[#D9571B]"></i>
            <p class="text-[#927D6D] mt-2 text-sm">Loading purchase info…</p>
        </div>`;

    fetch('/wallet/balance', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(wallet => {
            const balance = parseFloat(wallet.balance) || 0;
            const enough = balance >= currentBook.price;
            const shortfall = Math.max(0, currentBook.price - balance);

            content.innerHTML = `
                <div class="flex gap-4 mb-5 pb-4 border-b border-[#EDE5D9]">
                    <div class="w-16 h-20 bg-[#F5EEE5] rounded-xl flex items-center justify-center border border-[#EAE0D3] shrink-0">
                        <i class="ti ti-book text-2xl text-[#B94E22]"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-[#34271F] text-base truncate">${escapeHtml(currentBook.title)}</h4>
                        <p class="text-xs text-[#927D6D] mt-1">Lifetime access · PDF download</p>
                    </div>
                </div>
                <div class="bg-[#F8F3EC] rounded-xl p-4 mb-4 border border-[#EDE5D9] text-sm">
                    <div class="flex justify-between mb-2">
                        <span class="text-[#806553]">Book price</span>
                        <span class="font-semibold text-[#34271F]">TSh ${currentBook.price.toLocaleString()}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-[#806553]">Wallet balance</span>
                        <span class="font-semibold ${enough ? 'text-[#287443]' : 'text-[#A94319]'}">TSh ${balance.toLocaleString()}</span>
                    </div>
                    <div class="border-t border-[#EDE5D9] pt-3 mt-3 flex justify-between">
                        <span class="font-semibold text-[#34271F]">${enough ? 'Total' : 'Shortfall'}</span>
                        <span class="font-bold text-lg ${enough ? 'text-[#287443]' : 'text-[#A94319]'}">
                            TSh ${(enough ? currentBook.price : shortfall).toLocaleString()}
                        </span>
                    </div>
                </div>
                ${enough ? `
                    <button onclick="confirmPurchaseWithWallet()" class="btn-primary-glass w-full">
                        <i class="ti ti-shopping-cart-check"></i> Confirm Purchase (TSh ${currentBook.price.toLocaleString()})
                    </button>
                ` : `
                    <div class="bg-[#F5E9DD] border border-[#E8DCCE] rounded-xl p-4 mb-4">
                        <p class="text-sm text-[#A94319] font-semibold flex items-center gap-2 mb-1">
                            <i class="ti ti-alert-circle"></i> Insufficient wallet balance
                        </p>
                        <p class="text-xs text-[#806553]">You need TSh ${shortfall.toLocaleString()} more. Pay securely with PesaPal instead.</p>
                    </div>
                    <button onclick="payWithPesapal(${shortfall})" class="btn-primary-glass w-full">
                        <i class="ti ti-credit-card"></i> Pay TSh ${shortfall.toLocaleString()} with PesaPal
                    </button>
                    <p class="text-center text-[11px] text-[#A89783] mt-2">Secured payment via PesaPal</p>
                `}
                <p class="text-center text-[11px] text-[#A89783] mt-4 flex items-center justify-center gap-3">
                    <span>🔒 Secure</span><span>✓ Protected</span><span>📧 Receipt</span>
                </p>`;
        })
        .catch(() => {
            content.innerHTML = `
                <div class="text-center py-8">
                    <i class="ti ti-circle-x text-3xl text-[#A94319]"></i>
                    <p class="text-[#806553] mt-2 text-sm">Could not load wallet info</p>
                    <button onclick="closePurchaseModal()" class="mt-4 text-[#B94E22] text-sm">Close</button>
                </div>`;
        });
}

function confirmPurchaseWithWallet() {
    const content = document.getElementById('purchaseModalContent');
    content.innerHTML = `
        <div class="text-center py-8">
            <i class="ti ti-loader-2 animate-spin text-3xl text-[#D9571B]"></i>
            <p class="text-[#927D6D] mt-2 text-sm">Processing purchase…</p>
        </div>`;
    fetch(`/books/${currentBook.id}/purchase-wallet`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            closePurchaseModal();
            const m = document.getElementById('successModal');
            m.classList.remove('hidden'); m.classList.add('flex');
        } else {
            alert(data.message || 'Purchase failed');
        }
    })
    .catch(() => alert('Network error. Please try again.'));
}

function payWithPesapal(amount) {
    const content = document.getElementById('purchaseModalContent');
    content.innerHTML = `
        <div class="text-center py-8">
            <i class="ti ti-loader-2 animate-spin text-3xl text-[#D9571B]"></i>
            <p class="text-[#927D6D] mt-2 text-sm">Redirecting to PesaPal…</p>
            <p class="text-xs text-[#A89783] mt-2">Please wait while we prepare your secure payment</p>
        </div>
    `;
    setTimeout(() => {
        window.location.href = `/payment/pesapal/initiate?book_id=${currentBook.id}&amount=${amount}`;
    }, 1500);
}

function closePurchaseModal() {
    const m = document.getElementById('purchaseModal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
function closeSuccessAndRead() {
    const m = document.getElementById('successModal');
    m.classList.add('hidden'); m.classList.remove('flex');
    window.location.href = `{{ route('institution.public.read', [$institution->id, $book->id]) }}`;
}
function closeSuccessAndDownload() {
    const m = document.getElementById('successModal');
    m.classList.add('hidden'); m.classList.remove('flex');
    window.location.href = `{{ route('institution.public.download', [$institution->id, $book->id]) }}`;
}
</script>
@endpush

@endsection