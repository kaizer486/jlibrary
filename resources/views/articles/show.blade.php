@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">

    {{-- Back link --}}
    <div class="mb-4">
        <a href="{{ route('articles.index') }}"
           class="inline-flex items-center gap-1.5 text-jlibrary-600 hover:text-jlibrary-700 text-sm font-medium">
            <i class="ti ti-arrow-left"></i> Back to Articles & Research
        </a>
    </div>
    {{-- Rejection banner (only visible to owner if rejected) --}}
@auth
    @if($article->status === 'rejected' && $article->user_id === auth()->id())
        <div class="mb-4 bg-red-50 border-2 border-red-200 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <i class="ti ti-alert-triangle text-red-600 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-semibold text-red-800 text-sm">This article has been unpublished by an admin</p>
                    @if($article->admin_notes)
                        <p class="text-sm text-red-700 mt-1"><strong>Reason:</strong> {{ $article->admin_notes }}</p>
                    @else
                        <p class="text-sm text-red-700 mt-1">No reason was provided.</p>
                    @endif
                    @if($article->rejected_at)
                        <p class="text-xs text-red-500 mt-2">Unpublished {{ $article->rejected_at->diffForHumans() }}</p>
                    @endif
                    <p class="text-xs text-red-600 mt-2">Only you can see this notice. Other users cannot access this article.</p>
                </div>
            </div>
        </div>
    @endif
@endauth

    <div class="grid lg:grid-cols-[1fr_320px] gap-6 items-start">

        {{-- Main content --}}
        <div class="space-y-6">

            {{-- Title + meta --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                @if($article->category)
                    <span class="inline-block bg-jlibrary-50 text-jlibrary-700 text-xs font-semibold uppercase tracking-wide px-3 py-1 rounded-full mb-3">
                        {{ $article->category }}
                    </span>
                @endif

                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">{{ $article->title }}</h1>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-600 mb-4">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ti ti-user text-jlibrary-600"></i> {{ $article->author }}
                    </span>
                    @if($article->publication_year)
                        <span class="inline-flex items-center gap-1.5">
                            <i class="ti ti-calendar text-jlibrary-600"></i> {{ $article->publication_year }}
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ti ti-file-text text-jlibrary-600"></i> {{ $article->total_pages }} pages
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ti ti-eye text-jlibrary-600"></i> {{ number_format($article->views_count) }} views
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ti ti-download text-jlibrary-600"></i> {{ number_format($article->downloads) }} downloads
                    </span>
                </div>

                @if($article->co_authors)
                    <p class="text-sm text-gray-600 mb-2">
                        <strong class="text-gray-700">Co-authors:</strong> {{ $article->co_authors }}
                    </p>
                @endif
                @if($article->institution_affiliation)
                    <p class="text-sm text-gray-600 mb-2">
                        <strong class="text-gray-700">Affiliation:</strong> {{ $article->institution_affiliation }}
                    </p>
                @endif
                @if($article->doi)
                    <p class="text-sm text-gray-600">
                        <strong class="text-gray-700">DOI:</strong>
                        <a href="https://doi.org/{{ $article->doi }}" target="_blank" rel="noopener"
                           class="text-jlibrary-600 hover:underline">{{ $article->doi }}</a>
                    </p>
                @endif
            </div>

            {{-- Abstract --}}
            @if($article->abstract)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="ti ti-file-description text-jlibrary-600"></i> Abstract
                    </h2>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $article->abstract }}</p>
                </div>
            @endif

            {{-- Description --}}
            @if($article->description)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="ti ti-align-left text-jlibrary-600"></i> About This Document
                    </h2>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $article->description }}</p>
                </div>
            @endif

            {{-- Keywords --}}
            @if($article->keywords)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="ti ti-tag text-jlibrary-600"></i> Keywords
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $article->keywords) as $keyword)
                            <span class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">
                                {{ trim($keyword) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Related --}}
            @if($related->count() > 0)
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-3">Related Articles</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($related as $r)
                            <a href="{{ route('articles.show', $r) }}"
                               class="bg-white rounded-xl shadow-sm border border-gray-200 hover:border-jlibrary-400 hover:shadow-md transition p-4 flex gap-3">
                                <div class="w-16 h-16 bg-gradient-to-br from-jlibrary-500 to-purple-700 rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                                    @if($r->cover_image)
                                        <img src="{{ $r->cover_url }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <i class="ti ti-file-text text-2xl text-white/60"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-gray-900 line-clamp-2">{{ $r->title }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $r->author }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-4 lg:sticky lg:top-24">

            {{-- Download card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">
                <p class="text-xs uppercase tracking-wider text-jlibrary-600 font-bold mb-2">
                    Free Download
                </p>
                <p class="text-sm text-gray-600 mb-4">
                    Open access · No account required for reading. Download the full PDF.
                </p>
                <a href="{{ route('articles.download', $article) }}"
                   class="w-full inline-flex items-center justify-center gap-2 bg-jlibrary-600 hover:bg-jlibrary-700 text-white font-semibold px-4 py-3 rounded-lg transition shadow-sm">
                    <i class="ti ti-download"></i> Download PDF
                </a>
                <a href="{{ $article->file_url }}" target="_blank" rel="noopener"
                   class="w-full mt-2 inline-flex items-center justify-center gap-2 border border-jlibrary-300 text-jlibrary-600 hover:bg-jlibrary-50 font-semibold px-4 py-3 rounded-lg transition">
                    <i class="ti ti-book-open"></i> Read Online
                </a>
            </div>

            {{-- Publisher --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-2">Published by</p>
                <p class="font-bold text-gray-900 text-base">{{ $article->author }}</p>
                @if($article->user)
                    <p class="text-xs text-gray-500 mt-1">{{ $article->user->email }}</p>
                @endif
                @if($article->institution_affiliation)
                    <p class="text-xs text-gray-600 mt-2">
                        <i class="ti ti-building"></i> {{ $article->institution_affiliation }}
                    </p>
                @endif
                <p class="text-xs text-gray-400 mt-3">
                    Published {{ $article->created_at->diffForHumans() }}
                </p>
            </div>

            {{-- Stats --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-3">Quick Stats</p>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 flex items-center gap-2">
                            <i class="ti ti-eye text-jlibrary-600"></i> Views
                        </span>
                        <span class="font-semibold text-gray-900">{{ number_format($article->views_count) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 flex items-center gap-2">
                            <i class="ti ti-download text-jlibrary-600"></i> Downloads
                        </span>
                        <span class="font-semibold text-gray-900">{{ number_format($article->downloads) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 flex items-center gap-2">
                            <i class="ti ti-file-text text-jlibrary-600"></i> Pages
                        </span>
                        <span class="font-semibold text-gray-900">{{ $article->total_pages }}</span>
                    </div>
                </div>
            </div>

            {{-- Owner actions --}}
         {{-- Owner actions --}}
@auth
    @if($article->user_id === auth()->id())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 space-y-2">
            <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-2">Your Article</p>

            <a href="{{ route('articles.edit', $article) }}"
               class="w-full inline-flex items-center justify-center gap-2 text-jlibrary-600 border border-jlibrary-200 hover:bg-jlibrary-50 font-semibold px-4 py-2.5 rounded-lg transition text-sm">
                <i class="ti ti-edit"></i> Edit Article
            </a>

            <form action="{{ route('articles.destroy', $article) }}" method="POST"
                  onsubmit="return confirm('Delete this article permanently?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 text-red-600 border border-red-200 hover:bg-red-50 font-semibold px-4 py-2.5 rounded-lg transition text-sm">
                    <i class="ti ti-trash"></i> Delete Article
                </button>
            </form>
        </div>
    @endif
@endauth
        </aside>
    </div>
</div>
@endsection