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

    .notes-page {
        width: 100%;
        padding: 1rem 0 3rem;
    }

    /* ══════════ HEADER ══════════ */
    .notes-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid #e5e7eb;
    }
    .notes-header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.6rem 1.1rem;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #4b5563;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: border-color 0.15s, color 0.15s;
    }
    .back-btn:hover { border-color: #EA580C; color: #EA580C; }

    .notes-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #111827;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .notes-title i { color: #EA580C; }
    .notes-subtitle {
        color: #6b7280;
        font-size: 0.85rem;
        margin: 0.2rem 0 0 0;
    }

    /* ══════════ FILTERS ══════════ */
    .filter-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: stretch;
    }
    .filter-search {
        flex: 1 1 320px;
        min-width: 220px;
        position: relative;
    }
    .filter-search i {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 1rem;
        pointer-events: none;
    }
    .filter-search input {
        width: 100%;
        padding: 0.65rem 0.9rem 0.65rem 2.5rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #111827;
        font-size: 0.875rem;
        outline: none;
        transition: border-color 0.15s, background 0.15s;
    }
    .filter-search input:focus { border-color: #EA580C; background: #ffffff; }

    .filter-select {
        padding: 0.65rem 2.25rem 0.65rem 0.9rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #111827;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.85rem center;
        transition: border-color 0.15s, background 0.15s;
    }
    .filter-select:focus { border-color: #EA580C; background-color: #ffffff; }

    .btn-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.65rem 1.25rem;
        background: #EA580C;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-search:hover { background: #C2410C; }

    .btn-clear {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.65rem 1rem;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #6b7280;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: border-color 0.15s, color 0.15s;
    }
    .btn-clear:hover { border-color: #EA580C; color: #EA580C; }

    /* ══════════ GRID ══════════ */
    .notes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1rem;
    }
    @media (min-width: 1400px) {
        .notes-grid { grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); }
    }

    /* ══════════ CARD ══════════ */
    .note-card {
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .note-card:hover {
        border-color: #fed7aa;
        box-shadow: 0 4px 16px rgba(234, 88, 12, 0.08);
    }

    .note-card-body {
        flex: 1;
        padding: 1.1rem 1.1rem 0.9rem;
        display: flex;
        flex-direction: column;
    }

    .note-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 0.9rem;
        gap: 0.75rem;
    }
    .note-card-icon {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .note-card-type {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.2rem 0.55rem;
        border-radius: 5px;
        flex-shrink: 0;
        align-self: flex-start;
    }

    .note-card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 0.35rem 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .note-card-subject {
        font-size: 0.75rem;
        color: #EA580C;
        font-weight: 600;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .note-card-desc {
        font-size: 0.8rem;
        color: #6b7280;
        line-height: 1.5;
        margin: 0 0 0.75rem 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .note-card-author {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-top: auto;
        padding-top: 0.25rem;
    }
    .note-card-author-avatar {
        width: 1.6rem;
        height: 1.6rem;
        border-radius: 50%;
        background: #ecfeff;
        color: #0891b2;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.65rem;
        font-weight: 800;
    }
    .note-card-author-name {
        font-size: 0.75rem;
        font-weight: 600;
        color: #4b5563;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ══════════ CARD ACTIONS (bottom bar) ══════════ */
    .note-card-actions {
        display: flex;
        align-items: center;
        border-top: 1px solid #f3f4f6;
        background: #fafbfc;
    }
    .note-card-meta {
        display: flex;
        gap: 0.9rem;
        font-size: 0.7rem;
        color: #9ca3af;
        padding: 0 1.1rem;
        flex: 1;
    }
    .note-card-meta span {
        display: flex;
        align-items: center;
        gap: 0.2rem;
    }

    .btn-download {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.7rem 1.1rem;
        background: #EA580C;
        color: white;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        border-left: 1px solid #f3f4f6;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .btn-download:hover { background: #C2410C; color: white; }
    .btn-download i { font-size: 0.9rem; }

    /* ══════════ EMPTY STATE ══════════ */
    .empty-state {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 3rem 2rem;
        text-align: center;
    }
    .empty-state-icon {
        width: 3.5rem;
        height: 3.5rem;
        margin: 0 auto 1rem;
        border-radius: 50%;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .empty-state-icon i {
        font-size: 1.75rem;
        color: #d1d5db;
    }
    .empty-state h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #374151;
        margin: 0 0 0.4rem 0;
    }
    .empty-state p {
        color: #9ca3af;
        font-size: 0.875rem;
        margin: 0 0 1rem 0;
    }

    @media (max-width: 640px) {
        .notes-header { flex-direction: column; align-items: flex-start; }
        .filter-search { flex-basis: 100%; }
        .filter-select { flex: 1; min-width: 0; }
        .btn-search, .btn-clear { flex: 1; }
    }
</style>

<div class="notes-page">

    {{-- HEADER --}}
    <div class="notes-header">
        <div class="notes-header-left">
            <a href="{{ route('institution.public.index', $institution->id) }}" class="back-btn">
                <i class="ti ti-arrow-left"></i>
                Back
            </a>
            <div>
                <h1 class="notes-title">
                    <i class="ti ti-file-text"></i>
                    Notes Library
                </h1>
                <p class="notes-subtitle">
                    {{ $institution->name }} · {{ $notes->total() }} {{ Str::plural('note', $notes->total()) }}
                </p>
            </div>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="filter-card">
        <form method="GET" class="filter-form">
            <div class="filter-search">
                <i class="ti ti-search"></i>
                <input type="text" name="search"
                       placeholder="Search by title, subject, or instructor..."
                       value="{{ request('search') }}">
            </div>

            <select name="instructor_id" class="filter-select">
                <option value="">All Instructors</option>
                @foreach($instructors as $instructor)
                    <option value="{{ $instructor->id }}" {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>
                        {{ $instructor->full_name }}
                    </option>
                @endforeach
            </select>

            <select name="subject" class="filter-select">
                <option value="all">All Subjects</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject }}" {{ request('subject') == $subject ? 'selected' : '' }}>
                        {{ $subject }}
                    </option>
                @endforeach
            </select>

            <select name="type" class="filter-select">
                <option value="all">All Types</option>
                <option value="pdf" {{ request('type') == 'pdf' ? 'selected' : '' }}>PDF</option>
                <option value="doc" {{ request('type') == 'doc' ? 'selected' : '' }}>Word</option>
                <option value="docx" {{ request('type') == 'docx' ? 'selected' : '' }}>Word</option>
                <option value="ppt" {{ request('type') == 'ppt' ? 'selected' : '' }}>PowerPoint</option>
                <option value="pptx" {{ request('type') == 'pptx' ? 'selected' : '' }}>PowerPoint</option>
                <option value="xls" {{ request('type') == 'xls' ? 'selected' : '' }}>Excel</option>
                <option value="xlsx" {{ request('type') == 'xlsx' ? 'selected' : '' }}>Excel</option>
            </select>

            <button type="submit" class="btn-search">
                <i class="ti ti-search"></i>
                Search
            </button>

            @if(request()->anyFilled(['search', 'instructor_id']) || (request('subject') && request('subject') !== 'all') || (request('type') && request('type') !== 'all'))
                <a href="{{ route('institution.notes.index') }}" class="btn-clear">
                    <i class="ti ti-x"></i>
                    Clear
                </a>
            @endif
        </form>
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
                                <i class="ti {{ $note->file_icon }}" style="font-size: 1.35rem; color: {{ $note->file_color }};"></i>
                            </div>
                            <span class="note-card-type" style="background: {{ $note->file_color }}12; color: {{ $note->file_color }};">
                                {{ $note->file_type }}
                            </span>
                        </div>

                        <h3 class="note-card-title">{{ $note->title }}</h3>

                        @if($note->subject)
                            <p class="note-card-subject">
                                <i class="ti ti-tag"></i>
                                {{ $note->subject }}
                            </p>
                        @endif

                        @if($note->description)
                            <p class="note-card-desc">{{ $note->description }}</p>
                        @endif

                        <div class="note-card-author">
                            <div class="note-card-author-avatar">
                                {{ strtoupper(substr($note->instructor->full_name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="note-card-author-name">
                                {{ $note->instructor->full_name ?? 'Unknown' }}
                            </span>
                        </div>
                    </a>

                    {{-- Bottom action bar --}}
                    <div class="note-card-actions">
                        <div class="note-card-meta">
                            <span><i class="ti ti-file"></i> {{ $note->file_size_human }}</span>
                            <span><i class="ti ti-download"></i> {{ $note->downloads }}</span>
                        </div>
                        <a href="{{ route('institution.notes.download', $note) }}" class="btn-download">
                            <i class="ti ti-download"></i>
                            Download
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $notes->withQueryString()->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="ti ti-file-text"></i>
            </div>
            <h3>
                @if(request()->anyFilled(['search', 'instructor_id', 'subject', 'type']))
                    No notes match your filters
                @else
                    No notes uploaded yet
                @endif
            </h3>
            <p>
                @if(request()->anyFilled(['search', 'instructor_id', 'subject', 'type']))
                    Try a different search term or clear the filters.
                @else
                    Notes will appear here once your instructors start uploading.
                @endif
            </p>
            @if(request()->anyFilled(['search', 'instructor_id', 'subject', 'type']))
                <a href="{{ route('institution.notes.index') }}" class="btn-search" style="text-decoration: none;">
                    <i class="ti ti-refresh"></i>
                    Clear Filters
                </a>
            @endif
        </div>
    @endif

</div>

@endsection