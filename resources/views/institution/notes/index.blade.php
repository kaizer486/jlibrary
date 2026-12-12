@extends('layouts.library')

@section('title', $institution->name . ' - Notes')

@section('content')

<style>
    /* Kill the layout's container padding for this page */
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

    /* Small breathing room below the topbar */
    .content-wrapper > .container {
        padding-top: 12px !important;
    }

    .notes-page {
        width: 100%;
        padding: 0 0 3rem;
        margin: 0;
    }

    /* ══════════ HERO HEADER ══════════ */
    .notes-hero {
        background: linear-gradient(135deg, #e94d10f6 0%, #dd5a13f1 70%, #d35b2cfd 100%);
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(249, 115, 22, 0.25);
        border: 2px solid rgba(255, 255, 255, 0.4);
        margin: 0 0 1.75rem 0;
    }
    .notes-hero::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #FB923C, #FBBF24);
        z-index: 2;
    }
    .notes-hero-content {
        position: relative;
        z-index: 1;
        padding: 1.75rem 2.25rem 2rem;
    }

    .notes-hero-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.55rem;
        margin-bottom: 1.4rem;
    }

    .notes-hero-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        margin-bottom: 0.3rem;
    }
    .notes-hero-title i {
        color: rgba(255, 255, 255, 0.85);
        font-size: 1.65rem;
    }
    .notes-hero-title h1 {
        font-size: 1.9rem;
        font-weight: 800;
        color: #ffffff !important;
        font-family: 'Playfair Display', serif;
        text-shadow: 0 2px 20px rgba(0, 0, 0, 0.15);
        margin: 0;
        letter-spacing: -0.01em;
        line-height: 1.15;
    }

    .notes-hero-subtitle {
        color: rgba(255, 255, 255, 0.92) !important;
        font-size: 0.95rem;
        margin: 0;
        text-shadow: 0 1px 10px rgba(0, 0, 0, 0.1);
        font-weight: 500;
    }

    .notes-hero-count {
        color: rgba(255, 255, 255, 0.72) !important;
        font-size: 0.85rem;
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .notes-hero-count i { font-size: 0.95rem; }
    .notes-hero-count strong { color: #ffffff; font-weight: 700; }

    /* Back button */
    .notes-hero-back {
        position: absolute;
        top: 1.1rem;
        left: 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.6rem 1.15rem;
        background: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        color: #EA580C;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        z-index: 3;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
    }
    .notes-hero-back i { font-size: 1rem; }
    .notes-hero-back:hover {
        background: #FFF7ED;
        color: #C2410C;
        transform: translateX(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    }

    /* ══════════ FILTERS ══════════ */
    .notes-hero-filters {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr auto auto auto; /* Search expands, others shrink to fit */
        gap: 0.55rem;
        align-items: center;
    }
    .filter-search {
        position: relative;
        width: 100%;
    }
    .filter-search i {
        position: absolute;
        left: 0.95rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 1.05rem;
        pointer-events: none;
    }
    .filter-search input {
        width: 100%;
        padding: 0.75rem 0.95rem 0.75rem 2.65rem;
        background: #ffffff;
        border: 1.5px solid #ffffff;
        border-radius: 10px;
        color: #111827;
        font-size: 0.875rem;
        outline: none;
        transition: all 0.2s ease;
    }
    .filter-search input:focus {
        background: #ffffff;
        border-color: #FB923C;
        box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.35);
    }
    .filter-search input::placeholder { color: #9ca3af; }

    .filter-select {
        padding: 0.75rem 2.4rem 0.75rem 0.95rem;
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
        width: auto;
    }
    .filter-select:focus {
        background-color: #ffffff;
        border-color: #FB923C;
        box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.35);
    }

    .btn-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #F97316, #EA580C);
        color: #ffffff;
        border: 1.5px solid #EA580C;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 3px 10px rgba(234, 88, 12, 0.22);
        white-space: nowrap;
    }
    .btn-search:hover {
        background: linear-gradient(135deg, #EA580C, #C2410C);
        border-color: #C2410C;
        box-shadow: 0 5px 16px rgba(234, 88, 12, 0.32);
        transform: translateY(-1px);
    }

    .btn-clear {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.75rem 1.1rem;
        background: #ffffff;
        border: 1.5px solid #ffffff;
        border-radius: 10px;
        color: #6b7280;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-clear:hover {
        border-color: #EA580C;
        color: #EA580C;
        background: #FFF7ED;
    }

    /* ══════════ CONTEXT BANNER ══════════ */
    .context-banner {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        padding: 0.85rem 1.15rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    .context-banner i { color: #ffffff; font-size: 1.25rem; flex-shrink: 0; margin-top: 0.1rem; }
    .context-banner .ctx-title { font-size: 0.85rem; font-weight: 700; color: #ffffff; margin: 0; text-shadow: 0 1px 4px rgba(0,0,0,0.1); }
    .context-banner .ctx-detail { font-size: 0.8rem; color: rgba(255, 255, 255, 0.9); margin: 0.15rem 0 0 0; display: flex; flex-wrap: wrap; gap: 0.4rem; align-items: center; }
    .context-chip {
        display: inline-block; padding: 0.15rem 0.5rem; border-radius: 6px;
        font-size: 0.7rem; font-weight: 700; background: rgba(255, 255, 255, 0.25);
        color: #ffffff; border: 1px solid rgba(255,255,255,0.2);
    }

    .context-toggle {
        display: inline-flex; align-items: center; gap: 0.4rem;
        padding: 0.4rem 0.8rem; background: rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px;
        font-size: 0.75rem; color: #ffffff; cursor: pointer;
        font-weight: 600; transition: all 0.2s; white-space: nowrap;
    }
    .context-toggle:hover { background: rgba(0, 0, 0, 0.25); }
    .context-toggle input { accent-color: #ffffff; width: 0.9rem; height: 0.9rem; }

    /* ══════════ GRID ══════════ */
    .notes-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.2rem;
    }
    @media (max-width: 1024px) {
        .notes-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .notes-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.75rem; }
    }

    /* ══════════ CARD ══════════ */
    .note-card {
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 2px solid #e8d9c8;
        border-radius: 16px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 2px rgba(80, 50, 20, 0.04), 0 4px 12px rgba(80, 50, 20, 0.03);
    }
    .note-card:hover {
        border-color: #f5b48a;
        box-shadow: 0 4px 8px rgba(234, 88, 12, 0.08), 0 16px 40px rgba(234, 88, 12, 0.14);
        transform: translateY(-4px);
    }

    .note-card-body {
        flex: 1;
        padding: 1.35rem 1.35rem 1rem;
        display: flex;
        flex-direction: column;
    }

    .note-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 1rem;
        gap: 0.75rem;
    }
    .note-card-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 2px solid rgba(0, 0, 0, 0.06);
        box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.6);
    }
    .note-card-type {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 0.3rem 0.65rem;
        border-radius: 6px;
        flex-shrink: 0;
        align-self: flex-start;
        border: 1.5px solid currentColor;
        opacity: 0.95;
    }

    .note-card-title {
        font-size: 1.02rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 0.45rem 0;
        line-height: 1.4;
        letter-spacing: -0.01em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .note-card-subject {
        font-size: 0.75rem;
        color: #EA580C;
        font-weight: 700;
        margin: 0 0 0.6rem 0;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .note-card-desc {
        font-size: 0.82rem;
        color: #6b7280;
        line-height: 1.55;
        margin: 0 0 1rem 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .note-card-author-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #f3e8dc;
        margin-top: auto;
    }
    
    .note-author-info {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex: 1;
    }
    
    .note-card-author-avatar {
        width: 2.2rem;
        height: 2.2rem;
        border-radius: 50%;
        background: #f3f4f6;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1.5px solid #e5e7eb;
    }
    
    .note-author-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    
    .note-card-author-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: #111827;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .note-card-author-role {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 500;
    }
    
    .note-file-size {
        font-size: 0.8rem;
        color: #6b7280;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        padding-left: 1rem;
        border-left: 1.5px solid #e5e7eb;
        white-space: nowrap;
    }

    .note-card-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #f3e8dc;
        padding: 0.85rem 1.35rem;
        background: #ffffff;
    }
    
    .note-card-downloads {
        font-size: 0.8rem;
        color: #6b7280;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
    }
    .note-card-downloads > i {
        color: #9ca3af;
        font-size: 1rem;
    }

    /* NEW PREMIUM BADGE STYLE */
    .placement-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.25rem 0.6rem;
        background: #FFF7ED;
        color: #EA580C;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        white-space: nowrap;
        margin-left: 0.25rem;
        transition: all 0.2s ease;
    }
    .placement-badge i {
        font-size: 0.85rem;
        color: #EA580C;
    }
    .note-card:hover .placement-badge {
        background: #EA580C;
        color: #ffffff;
        border-color: #EA580C;
    }
    .note-card:hover .placement-badge i {
        color: #ffffff;
    }

    .btn-download {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1.1rem;
        background: #EA580C;
        color: white;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.15s;
        white-space: nowrap;
        border: none;
    }
    .btn-download:hover { background: #C2410C; color: white; }
    .btn-download i { font-size: 1rem; }
    
    .btn-download.disabled {
        background: #e5e7eb; color: #9ca3af; cursor: not-allowed;
        pointer-events: none;
    }

    .empty-state {
        background: #ffffff;
        border: 2px dashed #e8d9c8;
        border-radius: 16px;
        padding: 3.5rem 2rem;
        text-align: center;
    }
    .empty-state-icon {
        width: 4rem;
        height: 4rem;
        margin: 0 auto 1.25rem;
        border-radius: 50%;
        background: #FFF7ED;
        border: 2px solid #fed7aa;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .empty-state-icon i {
        font-size: 1.9rem;
        color: #EA580C;
    }
    .empty-state h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #374151;
        margin: 0 0 0.5rem 0;
    }
    .empty-state p {
        color: #9ca3af;
        font-size: 0.9rem;
        margin: 0 0 1.15rem 0;
    }

    /* ══════════ MOBILE OVERRIDES ══════════ */
    @media (max-width: 640px) {
        .notes-hero-content { padding: 1.25rem 0.75rem 1rem; }
        .notes-hero-title h1 { font-size: 1.4rem; }
        .notes-hero-subtitle { font-size: 0.85rem; }
        .notes-hero-inner { margin-bottom: 0.75rem; gap: 0.25rem; }
        
        .notes-hero-back { position: static; margin: 0 auto 0.75rem; padding: 0.4rem 0.8rem; }
        .notes-hero-back .back-label { display: inline; }

        .context-banner { flex-direction: column; padding: 0.5rem 0.75rem; margin-bottom: 0.75rem; gap: 0.25rem; }
        .context-banner .ctx-title { font-size: 0.75rem; }
        .context-banner .ctx-detail { display: none; }
        .context-toggle { padding: 0.25rem 0.5rem; font-size: 0.65rem; }

        /* ONE SINGLE ROW FILTER BAR */
        .notes-hero-filters { 
            grid-template-columns: minmax(40px, 1fr) auto auto auto; 
            gap: 0.25rem; 
        }
        
        .filter-search { padding: 0; }
        .filter-search input { 
            padding: 0.4rem 0.4rem 0.4rem 1.6rem; 
            font-size: 0.7rem; 
        }
        .filter-search i { font-size: 0.75rem; left: 0.5rem; }
        
        .filter-select { 
            width: auto;
            max-width: 85px;
            height: 2rem; 
            padding: 0 1.2rem 0 0.4rem;
            font-size: 0.65rem;
            background-position: right 0.3rem center;
            background-size: 8px;
            text-indent: 0;
            border-radius: 6px;
        }
        
        .btn-search { 
            padding: 0; 
            width: 2rem; 
            height: 2rem; 
            border-radius: 6px;
        }
        .btn-search span { display: none; }
        .btn-search i { font-size: 0.9rem; margin: 0; }

        .btn-clear { display: none; }

        /* Compact Card styles */
        .note-card { border-width: 1px; border-radius: 12px; }
        .note-card-body { padding: 0.8rem; }
        
        .note-card-top { margin-bottom: 0.5rem; align-items: center; }
        .note-card-icon { width: 2rem; height: 2rem; border-radius: 8px; }
        .note-card-icon i { font-size: 1rem !important; }
        .note-card-type { font-size: 0.55rem; padding: 0.15rem 0.4rem; }
        
        .note-card-title { font-size: 0.85rem; line-height: 1.3; min-height: 2.6em; margin-bottom: 0.25rem; }
        .note-card-subject { font-size: 0.65rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 0.35rem; }
        
        .note-card-desc { display: none; }
        
        .note-card-author-row { padding-top: 0.5rem; gap: 0.3rem; }
        .note-card-author-avatar { display: none; }
        .note-author-info { gap: 0; }
        .note-card-author-name { font-size: 0.65rem; }
        .note-card-author-role { display: none; }
        
        .note-file-size { display: none; }
        
        .note-card-actions { padding: 0.5rem 0.6rem; }
        .note-card-downloads { font-size: 0.6rem; gap: 0.3rem; }
        
        /* Mobile Placement Badge */
        .placement-badge {
            font-size: 0.55rem;
            padding: 0.15rem 0.4rem;
            margin-left: 0;
            gap: 0.2rem;
        }
        .placement-badge i {
            font-size: 0.7rem;
        }
        
        .btn-download { padding: 0.35rem; width: 1.6rem; height: 1.6rem; justify-content: center; border-radius: 6px; }
        .btn-download .download-text { display: none; }
        .btn-download i { font-size: 0.9rem; }
    }
</style>

<div class="notes-page">

    {{-- HERO HEADER --}}
    <div class="notes-hero">
        <a href="{{ route('institution.public.index', $institution->id) }}" class="notes-hero-back" title="Back to Library">
            <i class="ti ti-arrow-left"></i>
            <span class="back-label">Back to Library</span>
        </a>

        <div class="notes-hero-content">
            <div class="notes-hero-inner">
                <div class="notes-hero-title">
                    <i class="ti ti-file-text"></i>
                    <h1>Notes Library</h1>
                </div>
                <p class="notes-hero-subtitle">
                    {{ $institution->name }} — 
                    @if($viewerContext['is_student'])
                        Browse materials matching your academic context
                    @else
                        Browse and download study notes from your instructors
                    @endif
                </p>
                <p class="notes-hero-count">
                    <i class="ti ti-files"></i>
                    <strong>{{ $notes->total() }}</strong> {{ Str::plural('material', $notes->total()) }} available
                </p>
            </div>

     

            {{-- FILTERS --}}
            <form method="GET" class="notes-hero-filters">
                @if($viewerContext['include_previous_years'])
                    <input type="hidden" name="include_previous_years" value="1">
                @endif

                <div class="filter-search">
                    <i class="ti ti-search"></i>
                    <input type="text" name="search"
                           placeholder="Search by title, topic, or instructor..."
                           value="{{ request('search') }}">
                </div>

                <select name="instructor_id" class="filter-select" title="Filter by Instructor">
                    <option value="">All Instructors</option>
                    @foreach($instructors as $instructor)
                        <option value="{{ $instructor->id }}" {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>
                            {{ $instructor->full_name }}
                        </option>
                    @endforeach
                </select>

                <select name="material_type" class="filter-select" title="Filter by Material Type">
                    <option value="all">All Types</option>
                    @foreach($materialTypes as $value => $label)
                        <option value="{{ $value }}" {{ request('material_type') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-search" title="Search">
                    <i class="ti ti-search"></i>
                    <span>Search</span>
                </button>

                @if(request()->anyFilled(['search', 'instructor_id']) || (request('material_type') && request('material_type') !== 'all'))
                    <a href="{{ route('institution.notes.index', $viewerContext['include_previous_years'] ? ['include_previous_years' => 1] : []) }}" class="btn-clear" title="Clear Filters">
                        <i class="ti ti-x"></i>
                        <span class="hidden sm:inline">Clear</span>
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- NOTES GRID --}}
    @if($notes->count() > 0)
        <div class="notes-grid">
            @foreach($notes as $note)
                <div class="note-card">

                    {{-- Clickable body → detail page --}}
                    <a href="{{ route('institution.notes.show', $note) }}" class="note-card-body" style="text-decoration: none; color: inherit;">

                        <div class="note-card-top">
                            <div class="note-card-icon" style="background: {{ $note->file_color }}12;">
                                <i class="ti {{ $note->file_icon }}" style="font-size: 1.45rem; color: {{ $note->file_color }};"></i>
                            </div>
                            <span class="note-card-type" style="background: {{ $note->file_color }}12; color: {{ $note->file_color }};">
                                {{ $note->material_type_label }}
                            </span>
                        </div>

                        <h3 class="note-card-title">{{ $note->title }}</h3>

                        @if($note->topic)
                            <p class="note-card-subject">
                                <i class="ti ti-tag"></i>
                                {{ $note->topic }}
                            </p>
                        @endif

                        @if($note->description)
                            <p class="note-card-desc">{{ $note->description }}</p>
                        @endif

                        {{-- Author & File Size Row --}}
                        <div class="note-card-author-row">
                            <div class="note-author-info">
                                <div class="note-card-author-avatar">
                                    {{ strtoupper(substr($note->instructor->full_name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="note-author-text">
                                    <span class="note-card-author-name">
                                        {{ $note->instructor->full_name ?? 'Unknown' }}
                                    </span>
                                    <span class="note-card-author-role">
                                        {{ $note->instructor->getRoleLabel() ?? 'Instructor' }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="note-file-size">
                                <i class="ti ti-file"></i>
                                {{ $note->file_size_human }}
                            </div>
                        </div>
                    </a>

                    {{-- Bottom action bar --}}
                    <div class="note-card-actions">
                        <div class="note-card-downloads">
                            <i class="ti ti-download"></i> 
                            {{ $note->downloads }}
                            
                            @php
                                $firstPlacement = $note->placements->first();
                            @endphp
                            @if($firstPlacement)
                                <span class="placement-badge">
                                    <i class="ti ti-school"></i>
                                    @if($firstPlacement->programme) {{ $firstPlacement->programme->code }} · @endif
                                    Y{{ $firstPlacement->year_of_study }} · S{{ $firstPlacement->semester }}
                                </span>
                            @endif
                        </div>
                        
                        @if($note->allow_downloads)
                            <a href="{{ route('institution.notes.download', $note) }}" class="btn-download" title="Download Note">
                                <i class="ti ti-download"></i>
                                <span class="download-text">Download</span>
                            </a>
                        @else
                            <span class="btn-download disabled" title="Downloads are disabled for this material">
                                <i class="ti ti-lock"></i> <span class="download-text">View Only</span>
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $notes->appends(request()->query())->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="ti ti-file-off"></i>
            </div>
            <h3>
                @if(request()->anyFilled(['search', 'instructor_id']) || (request('material_type') && request('material_type') !== 'all'))
                    No materials match your filters
                @elseif($viewerContext['is_student'])
                    No materials available for your academic context
                @else
                    No materials uploaded yet
                @endif
            </h3>
            <p>
                @if(request()->anyFilled(['search', 'instructor_id']) || (request('material_type') && request('material_type') !== 'all'))
                    Try a different search term or clear the filters.
                @elseif($viewerContext['is_student'])
                    @if($viewerContext['programme'] || $viewerContext['year'])
                        Check back later, or ask your instructor to upload materials for your group.
                    @else
                        Your academic information (programme, year, semester) hasn't been set. Contact your administrator.
                    @endif
                @else
                    Learning materials will appear here once instructors start uploading.
                @endif
            </p>
        </div>
    @endif

</div>

@endsection