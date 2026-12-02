@extends('layouts.library')

@section('title', 'Reading — ' . $book->title . ' | ' . $institution->name)

@section('content')

<style>
    /* ==========================================
       WARM EDITORIAL READER
    ========================================== */
    .reader-bg {
        background: #f8f8f7;
        min-height: 100vh;
        color: #34271F;
    }

    .reader-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #A94319;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s;
    }
    .reader-back-link:hover { color: #7A2E10; }

    .reader-back-sep { color: #D3C6B6; margin: 0 6px; }

    .reader-meta-link {
        color: #927D6D;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s;
    }
    .reader-meta-link:hover { color: #A94319; }

    .reader-header {
        background: #FFFDFA;
        border: 1px solid #EDE5D9;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
        padding: 20px 24px;
        position: relative;
        overflow: hidden;
    }
    .reader-header::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #A94319, #D9571B, #E27A3F);
    }
    .reader-title {
        font-size: 1.375rem;
        font-weight: 800;
        color: #34271F;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin: 0;
    }
    .reader-author { color: #927D6D; font-size: 0.9rem; margin-top: 4px; }
    .reader-author strong { color: #49362A; font-weight: 600; }
    .reader-meta-strip {
        display: flex; flex-wrap: wrap; gap: 16px;
        margin-top: 10px; font-size: 0.8rem; color: #927D6D;
    }
    .reader-meta-strip span { display: inline-flex; align-items: center; gap: 5px; }
    .reader-meta-strip i { color: #B94E22; font-size: 0.95rem; }

    .btn-reader-primary {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px 20px; border-radius: 10px;
        background: #D9571B; color: #fff; border: 1px solid #D9571B;
        font-weight: 700; font-size: 0.875rem; transition: all 0.2s ease;
        text-decoration: none; white-space: nowrap;
    }
    .btn-reader-primary:hover {
        background: #A94319; border-color: #A94319; color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(169, 67, 25, 0.22);
    }
    .btn-reader-secondary {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px 20px; border-radius: 10px;
        background: #F5E9DD; color: #A94319; border: 1px solid #E8DCCE;
        font-weight: 600; font-size: 0.875rem; transition: all 0.2s ease;
        text-decoration: none; white-space: nowrap; cursor: pointer;
    }
    .btn-reader-secondary:hover {
        background: #F3ECE2; border-color: #D9A47D; color: #7A2E10;
    }

    /* Fullscreen button (highlighted) */
    .btn-reader-fullscreen {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px 20px; border-radius: 10px;
        background: linear-gradient(135deg, #A94319, #D9571B);
        color: #fff; border: 1px solid #A94319;
        font-weight: 700; font-size: 0.875rem; transition: all 0.2s ease;
        text-decoration: none; white-space: nowrap; cursor: pointer;
        box-shadow: 0 4px 12px rgba(169, 67, 25, 0.25);
    }
    .btn-reader-fullscreen:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(169, 67, 25, 0.35);
    }

    .reader-progress-wrap {
        margin-top: 16px; padding-top: 16px; border-top: 1px solid #EDE5D9;
    }
    .reader-progress-label {
        display: flex; justify-content: space-between;
        font-size: 0.75rem; color: #927D6D; margin-bottom: 6px; font-weight: 500;
    }
    .reader-progress-track {
        width: 100%; height: 8px; background: #EDE5D9;
        border-radius: 999px; overflow: hidden;
    }
    .reader-progress-fill {
        height: 100%; border-radius: 999px;
        background: linear-gradient(90deg, #D9571B, #A94319);
        transition: width 0.5s ease;
    }
    .reader-progress-status {
        display: inline-flex; align-items: center; gap: 5px;
        margin-top: 8px; font-size: 0.75rem; font-weight: 600; color: #287443;
    }

    .reader-pdf-wrap {
        background: #FFFDFA;
        border: 1px solid #EDE5D9;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
        overflow: hidden;
        height: calc(100vh - 260px);
        min-height: 500px;
        position: relative;
    }
    .reader-pdf-wrap iframe {
        width: 100%; height: 100%; border: 0; display: block; background: #525659;
    }

    .reader-empty {
        background: #FFFDFA; border: 1px solid #EDE5D9;
        border-radius: 16px; padding: 64px 24px; text-align: center;
    }
    .reader-empty i {
        font-size: 4rem; color: rgba(169, 67, 25, 0.15);
        display: block; margin-bottom: 16px;
    }
    .reader-empty h3 {
        font-size: 1.25rem; font-weight: 700; color: #34271F; margin-bottom: 8px;
    }
    .reader-empty p {
        color: #927D6D; font-size: 0.9rem;
        max-width: 400px; margin: 0 auto 20px;
    }

    .reader-side {
        background: #FFFDFA; border: 1px solid #EDE5D9;
        border-radius: 16px; box-shadow: 0 4px 14px rgba(67, 44, 28, 0.04);
        padding: 20px;
    }
    .reader-side-title {
        font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em;
        color: #B94E22; font-weight: 700; margin-bottom: 12px;
    }

    .progress-btns { display: flex; gap: 6px; margin-top: 12px; flex-wrap: wrap; }
    .progress-btns button {
        flex: 1; min-width: 60px; padding: 6px 10px;
        border-radius: 8px; background: #F8F3EC; border: 1px solid #EDE5D9;
        color: #655348; font-size: 0.72rem; font-weight: 600;
        cursor: pointer; transition: all 0.2s;
    }
    .progress-btns button:hover {
        background: #F5E9DD; border-color: #D9A47D; color: #A94319;
    }
    .progress-btns button.active {
        background: #D9571B; border-color: #D9571B; color: #fff;
    }

    .kbd-hint {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 0.7rem; color: #927D6D;
    }
    .kbd-hint kbd {
        display: inline-block; padding: 1px 6px;
        background: #F8F3EC; border: 1px solid #EDE5D9; border-radius: 4px;
        font-family: monospace; font-size: 0.68rem; color: #655348; font-weight: 600;
    }

    /* ==========================================
       FULLSCREEN MODE
    ========================================== */
    body.reader-fullscreen-active {
        overflow: hidden;
    }

    body.reader-fullscreen-active .reader-bg > .max-w-7xl > *:not(.reader-fullscreen-root) {
        display: none !important;
    }

    /* Fullscreen overlay */
    .reader-fullscreen-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: #1a1a1a;
        display: none;
        flex-direction: column;
    }
    .reader-fullscreen-overlay.active {
        display: flex;
    }

    .reader-fullscreen-topbar {
        background: linear-gradient(90deg, #A94319, #D9571B);
        color: #fff;
        padding: 10px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-shrink: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .reader-fullscreen-topbar h3 {
        font-size: 0.9rem;
        font-weight: 700;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1;
        min-width: 0;
    }
    .reader-fullscreen-close {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.35);
        color: #fff;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: background 0.2s;
        flex-shrink: 0;
    }
    .reader-fullscreen-close:hover {
        background: rgba(255,255,255,0.3);
    }
    .reader-fullscreen-frame {
        flex: 1;
        background: #525659;
        position: relative;
        min-height: 0;
    }
    .reader-fullscreen-frame iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
    }

    @media (max-width: 768px) {
        .reader-pdf-wrap {
            height: calc(100vh - 320px);
            min-height: 400px;
        }
        .reader-title { font-size: 1.125rem; }
        .reader-fullscreen-topbar h3 { font-size: 0.8rem; }
    }
</style>

<div class="reader-bg">

    <div class="max-w-7xl mx-auto px-4 py-6">

        {{-- BREADCRUMB --}}
        <div class="mb-5 text-sm">
            <a href="{{ route('institution.public.index', $institution->id) }}" class="reader-back-link">
                <i class="ti ti-arrow-left"></i> Back to Library
            </a>
            <span class="reader-back-sep">·</span>
            <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}" class="reader-meta-link">
                Book Details
            </a>
        </div>

        {{-- HEADER --}}
        <div class="reader-header mb-5">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <h1 class="reader-title">{{ $book->title }}</h1>
                    <p class="reader-author">
                        by <strong>{{ $book->author ?? 'Unknown Author' }}</strong>
                    </p>
                    <div class="reader-meta-strip">
                        @if($book->category)
                            <span><i class="ti ti-category"></i> {{ $book->category }}</span>
                        @endif
                        @if($book->total_pages)
                            <span><i class="ti ti-file-text"></i> {{ $book->total_pages }} pages</span>
                        @endif
                        @if($book->language)
                            <span><i class="ti ti-language"></i> {{ $book->language }}</span>
                        @endif
                        @if($book->publication_year)
                            <span><i class="ti ti-calendar"></i> {{ $book->publication_year }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-shrink-0 flex-wrap">
                    @if($book->file_path)
                        <button type="button" onclick="enterFullscreen()" class="btn-reader-fullscreen">
                            <i class="ti ti-maximize"></i> Fullscreen
                        </button>
                        <a href="{{ url('media/' . $book->file_path) }}" target="_blank" rel="noopener"
                           class="btn-reader-secondary">
                            <i class="ti ti-external-link"></i> New Tab
                        </a>
                        <a href="{{ route('institution.public.download', [$institution->id, $book->id]) }}"
                           class="btn-reader-secondary">
                            <i class="ti ti-download"></i> Download
                        </a>
                    @endif
                </div>
            </div>

            @if($progress)
                <div class="reader-progress-wrap">
                    <div class="reader-progress-label">
                        <span><i class="ti ti-bookmark"></i> Reading Progress</span>
                        <span id="progress-percent" class="font-bold text-[#A94319]">
                            {{ $progress->progress_percent ?? 0 }}%
                        </span>
                    </div>
                    <div class="reader-progress-track">
                        <div id="progress-fill"
                             class="reader-progress-fill"
                             style="width: {{ $progress->progress_percent ?? 0 }}%"></div>
                    </div>
                    @if($progress->status === 'completed')
                        <div class="reader-progress-status">
                            <i class="ti ti-circle-check"></i> Completed
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- MAIN GRID --}}
        <div class="grid lg:grid-cols-[1fr_300px] gap-5 items-start">

            {{-- PDF Viewer --}}
            <div>
                @if($book->file_path)
                    <div class="reader-pdf-wrap">
                        <iframe
                            id="pdf-viewer"
                            src="{{ url('media/' . $book->file_path) }}#toolbar=1&navpanes=0&view=FitH"
                            title="{{ $book->title }}">
                            <p class="p-8 text-center text-gray-600">
                                Your browser doesn't support embedded PDFs.
                                <a href="{{ url('media/' . $book->file_path) }}" target="_blank" class="text-[#A94319] underline">
                                    Click here to open it in a new tab
                                </a>.
                            </p>
                        </iframe>
                    </div>
                    <p class="mt-3 text-xs text-[#927D6D] flex items-center gap-2">
                        <i class="ti ti-info-circle"></i>
                        For the best reading experience, tap
                        <strong class="text-[#A94319]">Fullscreen</strong>
                        or
                        <strong class="text-[#A94319]">New Tab</strong>.
                    </p>
                @else
                    <div class="reader-empty">
                        <i class="ti ti-file-off"></i>
                        <h3>No PDF available</h3>
                        <p>This book doesn't have a digital file attached yet. Please check back later or contact the librarian.</p>
                        <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}"
                           class="btn-reader-primary inline-flex">
                            <i class="ti ti-arrow-left"></i> Back to Book Details
                        </a>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-4 lg:sticky lg:top-24">

                @if($progress)
                    <div class="reader-side">
                        <p class="reader-side-title">📊 Mark Progress</p>
                        <p class="text-xs text-[#927D6D] mb-2">
                            Tap to update your reading position. Saves automatically.
                        </p>
                        <div class="progress-btns" id="progress-btns">
                            <button type="button" data-pct="10">10%</button>
                            <button type="button" data-pct="25">25%</button>
                            <button type="button" data-pct="50">50%</button>
                            <button type="button" data-pct="75">75%</button>
                            <button type="button" data-pct="100">Done</button>
                        </div>
                        <div id="progress-save-status" class="mt-2 text-xs text-[#927D6D] min-h-[16px]"></div>
                    </div>
                @endif

                <div class="reader-side">
                    <p class="reader-side-title">📖 About This Book</p>
                    @if($book->description)
                        <p class="text-xs text-[#655348] leading-relaxed line-clamp-6">
                            {{ $book->description }}
                        </p>
                    @else
                        <p class="text-xs text-[#927D6D] italic">No description available.</p>
                    @endif
                    <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}"
                       class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg bg-[#F5E9DD] text-[#A94319] border border-[#E8DCCE] hover:bg-[#F3ECE2] hover:text-[#7A2E10] transition">
                        <i class="ti ti-info-circle"></i> Full Details
                    </a>
                </div>

                @if($book->shelf_number || $book->floor || $book->section)
                    <div class="reader-side">
                        <p class="reader-side-title">📍 Physical Location</p>
                        <div class="space-y-1.5 text-xs text-[#655348]">
                            @if($book->shelf_number)
                                <p><strong class="text-[#34271F]">Shelf:</strong> {{ $book->shelf_number }}</p>
                            @endif
                            @if($book->floor)
                                <p><strong class="text-[#34271F]">Floor:</strong> {{ $book->floor }}</p>
                            @endif
                            @if($book->section)
                                <p><strong class="text-[#34271F]">Section:</strong> {{ $book->section }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="reader-side">
                    <p class="reader-side-title">⌨️ Shortcuts</p>
                    <div class="space-y-1.5">
                        <div class="kbd-hint">
                            <kbd>F</kbd> Toggle fullscreen
                        </div>
                        <div class="kbd-hint">
                            <kbd>Esc</kbd> Exit fullscreen
                        </div>
                    </div>
                </div>

            </aside>
        </div>

    </div>
</div>

{{-- ============================================================
     FULLSCREEN OVERLAY
============================================================ --}}
<div id="reader-fullscreen-overlay" class="reader-fullscreen-overlay">
    <div class="reader-fullscreen-topbar">
        <h3>
            <i class="ti ti-book" style="margin-right:6px;"></i>
            {{ $book->title }}
        </h3>
        <button type="button" onclick="exitFullscreen()" class="reader-fullscreen-close">
            <i class="ti ti-x"></i> Exit
        </button>
    </div>
    <div class="reader-fullscreen-frame">
        <iframe id="fullscreen-pdf" src="about:blank" title="{{ $book->title }}"></iframe>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bookId = {{ $book->id }};
    const institutionId = {{ $institution->id }};
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const pdfUrl = @json($book->file_path ? url('media/' . $book->file_path) : null);

    // ==========================================
    // PROGRESS UPDATE
    // ==========================================
    const progressBtns = document.getElementById('progress-btns');
    const progressFill = document.getElementById('progress-fill');
    const progressPercent = document.getElementById('progress-percent');
    const saveStatus = document.getElementById('progress-save-status');

    function setProgress(pct) {
        if (!csrf) return;
        if (saveStatus) saveStatus.textContent = '⏳ Saving...';

        fetch(`/institution/${institutionId}/library/${bookId}/progress`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                progress_percent: pct,
                status: pct >= 100 ? 'completed' : 'reading',
            }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                if (progressFill) progressFill.style.width = pct + '%';
                if (progressPercent) progressPercent.textContent = pct + '%';
                if (saveStatus) saveStatus.textContent = '✅ Saved';
                setTimeout(() => { if (saveStatus) saveStatus.textContent = ''; }, 2000);
                progressBtns?.querySelectorAll('button').forEach(b => {
                    b.classList.toggle('active', parseInt(b.dataset.pct) === pct);
                });
            } else {
                if (saveStatus) saveStatus.textContent = '❌ Failed to save';
            }
        })
        .catch(() => {
            if (saveStatus) saveStatus.textContent = '❌ Network error';
        });
    }

    if (progressBtns) {
        progressBtns.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
                setProgress(parseInt(btn.dataset.pct, 10));
            });
        });
    }

    // ==========================================
    // FULLSCREEN MODE
    // ==========================================
    window.enterFullscreen = function () {
        if (!pdfUrl) return;

        const overlay = document.getElementById('reader-fullscreen-overlay');
        const fullscreenIframe = document.getElementById('fullscreen-pdf');

        // Point the overlay iframe at the PDF
        fullscreenIframe.src = pdfUrl + '#toolbar=1&navpanes=0&view=FitH';

        // Show overlay
        overlay.classList.add('active');
        document.body.classList.add('reader-fullscreen-active');

        // Try native browser fullscreen on the overlay element
        if (overlay.requestFullscreen) {
            overlay.requestFullscreen().catch(() => {});
        } else if (overlay.webkitRequestFullscreen) {
            overlay.webkitRequestFullscreen();
        } else if (overlay.msRequestFullscreen) {
            overlay.msRequestFullscreen();
        }
    };

    window.exitFullscreen = function () {
        const overlay = document.getElementById('reader-fullscreen-overlay');
        const fullscreenIframe = document.getElementById('fullscreen-pdf');

        // Hide overlay
        overlay.classList.remove('active');
        document.body.classList.remove('reader-fullscreen-active');
        fullscreenIframe.src = 'about:blank';

        // Exit native fullscreen
        if (document.fullscreenElement) {
            document.exitFullscreen().catch(() => {});
        } else if (document.webkitFullscreenElement) {
            document.webkitExitFullscreen();
        } else if (document.msFullscreenElement) {
            document.msExitFullscreen();
        }
    };

    // Press F to toggle fullscreen, Esc to exit
    document.addEventListener('keydown', function (e) {
        // Don't hijack keys when typing in inputs
        if (['INPUT', 'TEXTAREA'].includes(e.target.tagName)) return;

        if (e.key === 'f' || e.key === 'F') {
            const overlay = document.getElementById('reader-fullscreen-overlay');
            if (overlay.classList.contains('active')) {
                exitFullscreen();
            } else {
                enterFullscreen();
            }
        }

        if (e.key === 'Escape') {
            const overlay = document.getElementById('reader-fullscreen-overlay');
            if (overlay.classList.contains('active')) {
                exitFullscreen();
            }
        }
    });

    // If user exits native fullscreen via browser chrome, close overlay too
    function handleFullscreenChange() {
        const isNativeFullscreen = !!(document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement);
        const overlay = document.getElementById('reader-fullscreen-overlay');
        if (!isNativeFullscreen && overlay.classList.contains('active')) {
            exitFullscreen();
        }
    }
    document.addEventListener('fullscreenchange', handleFullscreenChange);
    document.addEventListener('webkitfullscreenchange', handleFullscreenChange);
    document.addEventListener('msfullscreenchange', handleFullscreenChange);
});
</script>

@endsection