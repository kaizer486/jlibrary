@extends('layouts.super-admin')

@section('title', Str::limit($article->title, 50))

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Back --}}
    <div>
        <a href="{{ route('super-admin.articles.index') }}"
           class="inline-flex items-center gap-1.5 text-purple-600 hover:text-purple-700 text-sm font-medium">
            <i class="ti ti-arrow-left"></i> Back to Articles
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
            <i class="ti ti-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-[1fr_320px] gap-6 items-start">

        {{-- Main --}}
        <div class="space-y-6">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-20 h-28 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                        @if($article->cover_image)
                            <img src="{{ $article->cover_url }}" alt="" class="w-full h-full object-cover">
                        @else
                            <i class="ti ti-file-text text-white text-3xl"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $article->title }}</h1>
                        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600">
                            <span><i class="ti ti-user"></i> {{ $article->author }}</span>
                            <span><i class="ti ti-calendar"></i> {{ $article->created_at->format('M d, Y') }}</span>
                            <span><i class="ti ti-file-text"></i> {{ $article->total_pages }} pages</span>
                            @if($article->category)
                                <span><i class="ti ti-tag"></i> {{ $article->category }}</span>
                            @endif
                        </div>
                        <div class="mt-3">
                            @if($article->status === 'published')
                                <span class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full font-semibold">✅ Published</span>
                            @elseif($article->status === 'pending')
                                <span class="text-xs bg-amber-100 text-amber-700 px-3 py-1 rounded-full font-semibold">⏳ Pending</span>
                            @else
                                <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full font-semibold">❌ Rejected</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($article->description)
                    <div class="border-t pt-4">
                        <h3 class="text-sm font-bold text-gray-800 mb-2">Description</h3>
                        <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line">{{ $article->description }}</p>
                    </div>
                @endif
            </div>

            {{-- Preview --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="ti ti-file-pdf text-purple-600"></i> Document Preview
                </h3>
                @if($article->file_url)
                    <a href="{{ $article->file_url }}" target="_blank"
                       class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-5 py-2.5 rounded-lg font-semibold transition text-sm">
                        <i class="ti ti-download"></i> Open PDF
                    </a>
                @else
                    <p class="text-sm text-red-600">No PDF file attached.</p>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-4 lg:sticky lg:top-24">

            {{-- Admin actions --}}
            {{-- Admin actions --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">
    <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-3">Admin Actions</p>

    {{-- Show current rejection reason if rejected --}}
    @if($article->status === 'rejected' && $article->admin_notes)
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-3">
            <p class="text-xs font-semibold text-red-700 mb-1">Current rejection reason:</p>
            <p class="text-xs text-red-600">{{ $article->admin_notes }}</p>
            <p class="text-[10px] text-red-400 mt-1">
                Unpublished {{ $article->rejected_at?->diffForHumans() }}
            </p>
        </div>
    @endif

    {{-- Reject form with reason --}}
    @if($article->status !== 'rejected')
        <form action="{{ route('super-admin.articles.toggle-status', $article) }}" method="POST" class="mb-3">
            @csrf
            <label class="block text-xs font-semibold text-gray-700 mb-1">
                Reason for unpublishing
            </label>
            <textarea name="admin_notes" rows="3"
                      placeholder="Explain why — the author will see this..."
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500 focus:border-transparent mb-2"></textarea>
            <button type="submit" name="status" value="rejected"
                    onclick="return confirm('Unpublish (reject) this article? The author will be notified.')"
                    class="w-full inline-flex items-center justify-center gap-2 border border-red-300 text-red-600 hover:bg-red-50 font-semibold px-4 py-2.5 rounded-lg transition text-sm">
                <i class="ti ti-eye-off"></i> Unpublish & Notify Author
            </button>
        </form>
    @endif

    {{-- Republish button --}}
    @if($article->status === 'rejected' || $article->status === 'pending')
        <form action="{{ route('super-admin.articles.toggle-status', $article) }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" name="status" value="published"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-lg transition text-sm">
                <i class="ti ti-check"></i> Republish & Notify Author
            </button>
        </form>
    @endif

    <hr class="my-3">

    {{-- Delete --}}
    <form action="{{ route('super-admin.articles.destroy', $article) }}" method="POST"
          onsubmit="return confirm('Delete this article permanently? The author will be notified. This cannot be undone.')">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2.5 rounded-lg transition text-sm">
            <i class="ti ti-trash"></i> Delete Permanently & Notify
        </button>
    </form>
</div>
            {{-- Author --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-2">Author</p>
                <p class="font-bold text-gray-900 text-sm">{{ $article->author }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $article->user->email ?? '—' }}</p>
                <p class="text-xs text-gray-400 mt-2">User ID: #{{ $article->user_id }}</p>
            </div>

            {{-- Stats --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-3">Stats</p>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600"><i class="ti ti-eye text-purple-600"></i> Views</span>
                        <span class="font-semibold text-gray-900">{{ number_format($article->views_count) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600"><i class="ti ti-download text-purple-600"></i> Downloads</span>
                        <span class="font-semibold text-gray-900">{{ number_format($article->downloads) }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection