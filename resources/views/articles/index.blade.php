@extends('layouts.app')

@section('title', 'Articles & Research')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">

  {{-- Back link --}}
    <div class="mb-4">
        <a href="{{ route('library.index') }}"
           class="inline-flex items-center gap-1.5 text-jlibrary-600 hover:text-jlibrary-700 text-sm font-medium">
            <i class="ti ti-arrow-left"></i> Back to Global Library
        </a>
    </div>

    {{-- Header --}}
    <div class="mb-6">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="ti ti-file-text text-jlibrary-600"></i> Articles & Research
                </h1>
                <p class="text-sm text-gray-600 mt-1">
                    Free, open-access research papers and articles published by the JLIBRARY community.
                </p>
            </div>
            @auth
                <a href="{{ route('articles.create') }}"
                   class="inline-flex items-center gap-2 bg-jlibrary-600 hover:bg-jlibrary-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow-sm transition whitespace-nowrap">
                    <i class="ti ti-cloud-upload"></i> Publish an Article
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-2.5 rounded-lg transition whitespace-nowrap">
                    <i class="ti ti-login"></i> Login to Publish
                </a>
            @endauth
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('articles.index') }}" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" placeholder="Search by title, abstract, keywords..."
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent text-sm">
            </div>
            <select name="category"
                    class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 bg-white text-sm md:w-64">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="bg-jlibrary-600 text-white px-5 py-2.5 rounded-lg hover:bg-jlibrary-700 transition text-sm font-medium">
                <i class="ti ti-search"></i> Search
            </button>
            @if(request('search') || request('category'))
                <a href="{{ route('articles.index') }}"
                   class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-200 transition text-sm text-center">
                    <i class="ti ti-x"></i> Clear
                </a>
            @endif
        </form>
    </div>

    {{-- Result count --}}
    <div class="mb-4 text-sm text-gray-500">
        {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }}
        @if(request('category'))
            <span class="text-gray-400">·</span>
            <span class="font-medium text-jlibrary-600">{{ request('category') }}</span>
        @endif
    </div>

    {{-- Grid --}}
    @if($articles->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($articles as $article)
                <a href="{{ route('articles.show', $article) }}"
                   class="group bg-white rounded-xl shadow-sm border border-gray-200 hover:border-jlibrary-400 hover:shadow-lg transition overflow-hidden">

                    {{-- Cover / Placeholder --}}
                    <div class="aspect-[3/2] bg-gradient-to-br from-jlibrary-500 to-purple-700 relative overflow-hidden">
                        @if($article->cover_image)
                            <img src="{{ $article->cover_url }}"
                                 alt="{{ $article->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="ti ti-file-text text-6xl text-white/40 group-hover:scale-110 transition-transform duration-300"></i>
                            </div>
                        @endif

                        <div class="absolute top-2 left-2 bg-black/60 text-white text-xs px-2 py-0.5 rounded-full">
                            {{ $article->total_pages }} pages
                        </div>

                        @if($article->publication_year)
                            <div class="absolute top-2 right-2 bg-white/90 text-jlibrary-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                                {{ $article->publication_year }}
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="p-4">
                        @if($article->category)
                            <p class="text-xs text-jlibrary-600 font-semibold uppercase tracking-wide mb-1">
                                {{ Str::limit($article->category, 30) }}
                            </p>
                        @endif
                        <h3 class="font-bold text-gray-900 text-sm line-clamp-2 group-hover:text-jlibrary-600 transition mb-2">
                            {{ $article->title }}
                        </h3>
                        <p class="text-xs text-gray-600 line-clamp-1 mb-2">
                            <i class="ti ti-user"></i> {{ $article->author }}
                        </p>
                        @if($article->description)
                            <p class="text-xs text-gray-500 line-clamp-2 mb-3">{{ $article->description }}</p>
                        @endif
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <span><i class="ti ti-eye"></i> {{ number_format($article->views_count) }}</span>
                            <span><i class="ti ti-download"></i> {{ number_format($article->downloads) }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $articles->withQueryString()->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <i class="ti ti-file-off text-6xl text-gray-300 block mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No articles found</h3>
            <p class="text-sm text-gray-500 mb-4">
                @if(request('search') || request('category'))
                    Try adjusting your search or filter.
                @else
                    Be the first to publish an article on JLIBRARY.
                @endif
            </p>
            @auth
                <a href="{{ route('articles.create') }}"
                   class="inline-flex items-center gap-2 bg-jlibrary-600 hover:bg-jlibrary-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                    <i class="ti ti-cloud-upload"></i> Publish an Article
                </a>
            @endauth
        </div>
    @endif
</div>
@endsection