@extends('layouts.app')

@section('title', 'Reading: ' . $book->title)

@section('content')
@php
    $isPaid = $book->isPaidItem();
@endphp

<div class="min-h-screen bg-gray-100">

    <!-- Header -->
    <div class="bg-white shadow-sm border-b sticky top-0 z-10">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <a href="{{ route('library.show', $book) }}" class="text-gray-600 hover:text-purple-600 transition">
                        <i class="ti ti-arrow-left text-2xl"></i>
                    </a>
                    <div>
                        <h1 class="font-semibold text-gray-800">{{ $book->title }}</h1>
                        <p class="text-sm text-gray-500">by {{ $book->author }}</p>
                    </div>
                    <a href="{{ route('library.devices', $book->id) }}" class="text-xs text-gray-500 hover:text-purple-600 transition ml-2">
                        <i class="ti ti-device-desktop"></i> Devices
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    @if($isPaid)
                        <div class="text-sm text-gray-600">
                            Page <span id="currentPageDisplay">{{ $currentPage ?? 1 }}</span> of
                            <span id="totalPagesDisplay">{{ $book->total_pages }}</span>
                        </div>
                    @endif

                    @if(!$isPaid)
                        <a href="{{ route('library.download', $book) }}" class="bg-purple-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-purple-700 transition">
                            <i class="ti ti-download"></i> Download
                        </a>
                    @endif

                    <button onclick="toggleFullscreen()" class="bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-sm hover:bg-gray-300 transition">
                        <i class="ti ti-arrows-maximize"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Viewer -->
    <div class="container mx-auto px-4 py-6">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden relative">

            @if($isPaid)
                {{-- PAID: PDF.js + CSS watermark --}}
                <div id="secureReader" class="relative select-none" oncontextmenu="return false;"
                     style="min-height: calc(100vh - 160px); background:#333;">

                    {{-- Canvas wrap --}}
                    <div id="canvasWrap" class="flex justify-center items-start py-6 px-4">
                        <canvas id="pdfCanvas" class="shadow-2xl" style="max-width:100%; background:white;"></canvas>
                    </div>

                    {{-- Watermark overlay (absolute over the whole reader) --}}
                    <div id="watermarkOverlay" class="pointer-events-none"
                         style="position:absolute; inset:0; z-index:5; overflow:hidden;">
                        {{-- Filled by JS with repeating spans --}}
                    </div>

                    {{-- Loading state --}}
                    <div id="loadingBox" class="absolute inset-0 flex items-center justify-center bg-black/40 z-10">
                        <div class="text-white text-center">
                            <i class="ti ti-loader-2 animate-spin text-4xl mb-2 block"></i>
                            <p class="text-sm">Loading book…</p>
                        </div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-t relative z-10">
                    <button id="prevBtn" class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 disabled:opacity-40">
                        <i class="ti ti-chevron-left"></i> Previous
                    </button>
                    <div class="flex items-center gap-2">
                        <input id="pageInput" type="number" min="1" value="{{ $currentPage ?? 1 }}"
                               class="w-20 px-3 py-1.5 border rounded-lg text-center">
                        <button id="goBtn" class="px-3 py-1.5 rounded-lg bg-purple-600 text-white text-sm hover:bg-purple-700">Go</button>
                    </div>
                    <button id="nextBtn" class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 disabled:opacity-40">
                        Next <i class="ti ti-chevron-right"></i>
                    </button>
                </div>
            @else
                {{-- FREE: legacy iframe --}}
                <iframe id="pdfFrame"
                        src="{{ route('library.pdf', $book) }}#toolbar=1&navpanes=1&scrollbar=1&view=FitH"
                        class="w-full"
                        style="height: calc(100vh - 120px); min-height: 600px;">
                </iframe>
            @endif
        </div>
    </div>

    <div id="savedNotification" class="fixed bottom-6 right-6 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg opacity-0 transition-opacity pointer-events-none z-50">
        <i class="ti ti-check"></i> Progress saved
    </div>
</div>

<script>
@if($isPaid)
// Load PDF.js from CDN
(function() {
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
    script.onload = () => {
        window.pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        initSecureReader();
    };
    script.onerror = () => {
        document.getElementById('loadingBox').innerHTML =
            '<div class="text-white text-center p-6"><i class="ti ti-alert-circle text-4xl mb-2 block"></i><p class="text-sm">Could not load PDF.js</p></div>';
    };
    document.head.appendChild(script);
})();

function initSecureReader() {
    const bookId = {{ $book->id }};
    const userName = @json(auth()->user()->full_name ?? auth()->user()->name ?? 'Reader');
    const userId   = {{ auth()->id() }};
    const streamUrl = '{{ route("library.stream", $book) }}';

    let pdfDoc = null;
    let totalPages = 0;
    let currentPage = {{ $currentPage ?? 1 }} || 1;

    const canvas = document.getElementById('pdfCanvas');
    const ctx = canvas.getContext('2d');
    const loadingBox = document.getElementById('loadingBox');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const pageInput = document.getElementById('pageInput');
    const goBtn = document.getElementById('goBtn');
    const currentDisplay = document.getElementById('currentPageDisplay');
    const totalDisplay = document.getElementById('totalPagesDisplay');

    // Load PDF from authenticated stream
    pdfjsLib.getDocument({
        url: streamUrl,
        withCredentials: true
    }).promise.then(function(pdf) {
        pdfDoc = pdf;
        totalPages = pdf.numPages;
        totalDisplay.textContent = totalPages;
        loadingBox.style.display = 'none';
        renderPage(currentPage);
    }).catch(function(err) {
        loadingBox.innerHTML =
            '<div class="text-white text-center p-6"><i class="ti ti-alert-circle text-4xl mb-2 block"></i><p class="text-sm">Could not load book: ' + (err && err.message ? err.message : 'Unknown error') + '</p></div>';
    });

    function renderPage(n) {
        if (!pdfDoc) return;
        if (n < 1) n = 1;
        if (n > totalPages) n = totalPages;
        currentPage = n;
        pageInput.value = n;
        currentDisplay.textContent = n;
        prevBtn.disabled = n <= 1;
        nextBtn.disabled = n >= totalPages;

        pdfDoc.getPage(n).then(function(page) {
            const viewport = page.getViewport({ scale: 1.5 });
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            const renderCtx = {
                canvasContext: ctx,
                viewport: viewport
            };
            return page.render(renderCtx).promise;
        }).then(function() {
            // Redraw the CSS watermark after the canvas re-renders
            paintWatermark();
            saveProgress(n);
        });
    }

    // --- CSS Watermark overlay ---
    function paintWatermark() {
        const overlay = document.getElementById('watermarkOverlay');
        if (!overlay) return;

        // Clear and rebuild
        overlay.innerHTML = '';

        const label = `${userName} · ID ${userId}`;
        const canvasRect = canvas.getBoundingClientRect();
        const wrapRect = document.getElementById('secureReader').getBoundingClientRect();

        // Position watermark relative to the canvas within the overlay
        const offsetX = canvasRect.left - wrapRect.left;
        const offsetY = canvasRect.top - wrapRect.top;

        const style = document.createElement('style');
        style.textContent = `
            .wm-cell {
                position: absolute;
                color: rgba(255,255,255,0.18);
                font-size: 16px;
                font-weight: 700;
                transform: rotate(-30deg);
                pointer-events: none;
                user-select: none;
                white-space: nowrap;
                text-shadow: 0 0 2px rgba(0,0,0,0.25);
                mix-blend-mode: difference;
            }
        `;
        overlay.appendChild(style);

        // Grid: columns and rows covering the canvas with overlaps
        const stepX = 260;
        const stepY = 180;

        for (let y = offsetY - 40; y < offsetY + canvasRect.height + 40; y += stepY) {
            for (let x = offsetX - 60; x < offsetX + canvasRect.width + 60; x += stepX) {
                const span = document.createElement('span');
                span.className = 'wm-cell';
                span.style.left = x + 'px';
                span.style.top = y + 'px';
                span.textContent = label;
                overlay.appendChild(span);
            }
        }
    }

    // Repaint watermark on resize
    window.addEventListener('resize', () => {
        if (pdfDoc) paintWatermark();
    });

    // --- Progress save ---
    function saveProgress(page) {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        fetch('{{ route("library.progress", $book) }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ page: page, total_pages: totalPages || 1 })
        }).then(r => r.json()).then(data => {
            if (data.success) {
                const note = document.getElementById('savedNotification');
                note.classList.remove('opacity-0'); note.classList.add('opacity-100');
                setTimeout(() => { note.classList.remove('opacity-100'); note.classList.add('opacity-0'); }, 1200);
            }
        });
    }

    prevBtn.addEventListener('click', () => renderPage(currentPage - 1));
    nextBtn.addEventListener('click', () => renderPage(currentPage + 1));
    goBtn.addEventListener('click', () => renderPage(parseInt(pageInput.value, 10) || 1));
    pageInput.addEventListener('keydown', e => { if (e.key === 'Enter') renderPage(parseInt(pageInput.value, 10) || 1); });
    document.addEventListener('keydown', e => {
        if (['INPUT','TEXTAREA'].includes(e.target.tagName)) return;
        if (e.key === 'ArrowLeft') renderPage(currentPage - 1);
        if (e.key === 'ArrowRight') renderPage(currentPage + 1);
    });

    // Best-effort DRM
    canvas.addEventListener('dragstart', e => e.preventDefault());
    document.addEventListener('copy', e => { e.clipboardData.setData('text/plain', ''); e.preventDefault(); });
    document.addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && ['s','p','c','u'].includes(e.key.toLowerCase())) e.preventDefault();
    });

    window.toggleFullscreen = function () {
        const elem = document.documentElement;
        if (!document.fullscreenElement) elem.requestFullscreen();
        else document.exitFullscreen();
    };
}
@else
window.toggleFullscreen = function () {
    const elem = document.documentElement;
    if (!document.fullscreenElement) elem.requestFullscreen();
    else document.exitFullscreen();
};
@endif
</script>
@endsection