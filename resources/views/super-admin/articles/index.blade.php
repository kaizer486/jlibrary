@extends('layouts.super-admin')

@section('title', 'Articles & Research')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5 border-l-4 border-purple-500">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="text-xs text-gray-500 mt-1">📚 Total Articles</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 border-l-4 border-emerald-500">
            <p class="text-2xl font-bold text-emerald-600">{{ $stats['published'] }}</p>
            <p class="text-xs text-gray-500 mt-1">✅ Published</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 border-l-4 border-amber-500">
            <p class="text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
            <p class="text-xs text-gray-500 mt-1">⏳ Pending</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 border-l-4 border-red-500">
            <p class="text-2xl font-bold text-red-600">{{ $stats['rejected'] }}</p>
            <p class="text-xs text-gray-500 mt-1">❌ Rejected</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" placeholder="Search title, description, or author..."
                   value="{{ request('search') }}"
                   class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">

            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                <option value="">All Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>✅ Published</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
            </select>

            <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white max-w-[250px]">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition">
                <i class="ti ti-search"></i> Filter
            </button>

            @if(request()->anyFilled(['search', 'status', 'category']))
                <a href="{{ route('super-admin.articles.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    <i class="ti ti-x"></i> Clear
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    @if($articles->count() > 0)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr class="text-left text-xs text-gray-600 uppercase tracking-wider">
                            <th class="px-5 py-3 font-semibold">Article</th>
                            <th class="px-5 py-3 font-semibold">Author</th>
                            <th class="px-5 py-3 font-semibold">Category</th>
                            <th class="px-5 py-3 font-semibold">Pages</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Stats</th>
                            <th class="px-5 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-12 bg-gradient-to-br from-purple-500 to-indigo-600 rounded flex items-center justify-center shrink-0 overflow-hidden">
                                            @if($article->cover_image)
                                                <img src="{{ $article->cover_url }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <i class="ti ti-file-text text-white text-sm"></i>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('super-admin.articles.show', $article) }}"
                                               class="font-semibold text-gray-900 hover:text-purple-600 transition line-clamp-1">
                                                {{ Str::limit($article->title, 50) }}
                                            </a>
                                            <p class="text-xs text-gray-500">{{ $article->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-800 text-sm">{{ $article->author }}</p>
                                    <p class="text-xs text-gray-500">{{ $article->user->email ?? '—' }}</p>
                                </td>
                                <td class="px-5 py-4 text-gray-600 text-xs">
                                    {{ $article->category ? Str::limit($article->category, 25) : '—' }}
                                </td>
                                <td class="px-5 py-4 text-gray-600 text-sm">{{ $article->total_pages }}</td>
                                <td class="px-5 py-4">
                                    @if($article->status === 'published')
                                        <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-semibold">✅ Published</span>
                                    @elseif($article->status === 'pending')
                                        <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full font-semibold">⏳ Pending</span>
                                    @else
                                        <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full font-semibold">❌ Rejected</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-gray-600">
                                    <div class="flex flex-col gap-0.5">
                                        <span><i class="ti ti-eye"></i> {{ number_format($article->views_count) }}</span>
                                        <span><i class="ti ti-download"></i> {{ number_format($article->downloads) }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('super-admin.articles.show', $article) }}"
                                           class="text-purple-600 hover:text-purple-700 p-1" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <form action="{{ route('super-admin.articles.destroy', $article) }}" method="POST"
                                              onsubmit="return confirm('Delete this article permanently? This cannot be undone.')"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700 p-1" title="Delete">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $articles->withQueryString()->links() }}</div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <i class="ti ti-file-off text-6xl text-gray-300 block mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No articles found</h3>
            <p class="text-sm text-gray-500">
                @if(request()->anyFilled(['search', 'status', 'category']))
                    Try adjusting your filters.
                @else
                    No articles have been published yet.
                @endif
            </p>
        </div>
    @endif
</div>
@endsection