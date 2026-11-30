@extends('layouts.app')

@section('title', 'My Articles')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">

<div class="mb-4">
    <a href="{{ route('articles.index') }}"
       class="inline-flex items-center gap-1.5 text-jlibrary-600 hover:text-jlibrary-700 text-sm font-medium">
        <i class="ti ti-arrow-left"></i> Back to Articles & Research
    </a>
</div>

    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center gap-2">
                <i class="ti ti-file-text text-jlibrary-600"></i> My Articles
            </h1>
            <p class="text-sm text-gray-600 mt-1">All research papers and articles you've published.</p>
        </div>
        <a href="{{ route('articles.create') }}"
           class="inline-flex items-center gap-2 bg-jlibrary-600 hover:bg-jlibrary-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow-sm transition whitespace-nowrap">
            <i class="ti ti-cloud-upload"></i> Publish New Article
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
            <i class="ti ti-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if($articles->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
               <thead class="bg-gray-50 border-b border-gray-200">
    <tr class="text-left text-xs text-gray-600 uppercase tracking-wider">
        <th class="px-5 py-3 font-semibold">Title</th>
        <th class="px-5 py-3 font-semibold">Category</th>
        <th class="px-5 py-3 font-semibold">Status</th>
        <th class="px-5 py-3 font-semibold">Views</th>
        <th class="px-5 py-3 font-semibold">Published</th>
        <th class="px-5 py-3 font-semibold text-right">Actions</th>
    </tr>
</thead>
<tbody class="divide-y divide-gray-100">
    @foreach($articles as $article)
        <tr class="hover:bg-gray-50 transition">
            <td class="px-5 py-4">
                <a href="{{ route('articles.show', $article) }}"
                   class="font-semibold text-gray-900 hover:text-jlibrary-600 transition line-clamp-1">
                    {{ $article->title }}
                </a>
                <p class="text-xs text-gray-500 line-clamp-1 mt-1">{{ $article->author }}</p>
                @if($article->status === 'rejected' && $article->admin_notes)
                    <div class="mt-2 bg-red-50 border border-red-200 rounded-md px-2 py-1.5">
                        <p class="text-[11px] text-red-700">
                            <strong>Admin note:</strong> {{ $article->admin_notes }}
                        </p>
                    </div>
                @endif
            </td>
            <td class="px-5 py-4 text-gray-600 text-xs">{{ $article->category ?? '—' }}</td>
            <td class="px-5 py-4">
                @if($article->status === 'published')
                    <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-semibold">✅ Published</span>
                @elseif($article->status === 'pending')
                    <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full font-semibold">⏳ Pending</span>
                @else
                    <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full font-semibold">❌ Unpublished</span>
                @endif
            </td>
            <td class="px-5 py-4 text-gray-600">{{ number_format($article->views_count) }}</td>
            <td class="px-5 py-4 text-gray-500 text-xs">{{ $article->created_at->format('M d, Y') }}</td>
            <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-2">
                    <a href="{{ route('articles.show', $article) }}"
                       class="text-gray-600 hover:text-jlibrary-600 p-1" title="View">
                        <i class="ti ti-eye"></i>
                    </a>
                    <a href="{{ route('articles.edit', $article) }}"
                       class="text-blue-600 hover:text-blue-700 p-1" title="Edit">
                        <i class="ti ti-edit"></i>
                    </a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST"
                          onsubmit="return confirm('Delete this article permanently?')"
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

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
            <i class="ti ti-file-text text-6xl text-gray-300 block mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No articles yet</h3>
            <p class="text-sm text-gray-500 mb-6">
                You haven't published any research papers or articles yet.
            </p>
            <a href="{{ route('articles.create') }}"
               class="inline-flex items-center gap-2 bg-jlibrary-600 hover:bg-jlibrary-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                <i class="ti ti-cloud-upload"></i> Publish Your First Article
            </a>
        </div>
    @endif
</div>
@endsection