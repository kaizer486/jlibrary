@extends('layouts.app')

@section('title', 'Edit — ' . $article->title)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <div class="mb-5 flex items-center gap-4 text-sm">
        <a href="{{ route('articles.show', $article) }}" class="inline-flex items-center gap-1.5 text-jlibrary-600 hover:text-jlibrary-700 font-medium">
            <i class="ti ti-arrow-left"></i> Back to Article
        </a>
        <span class="text-gray-300">·</span>
        <a href="{{ route('articles.my') }}" class="inline-flex items-center gap-1.5 text-gray-600 hover:text-jlibrary-600 font-medium">
            My Articles
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="bg-gradient-to-r from-jlibrary-600 to-purple-700 px-6 py-5 text-white">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <i class="ti ti-edit"></i> Edit Article
            </h1>
            <p class="text-white/80 text-sm mt-1">Update the details of your published article.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-b border-green-200 px-6 py-3 text-sm text-green-800 flex items-center gap-2">
                <i class="ti ti-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border-b border-red-200 px-6 py-4">
                <p class="text-sm font-semibold text-red-800 mb-2">Please fix these errors:</p>
                <ul class="text-sm text-red-700 list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Document Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">{{ old('description', $article->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Category <span class="text-gray-400 font-normal">(optional)</span>
                </label>
                <select name="category" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 bg-white">
                    <option value="">— No category —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $article->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Total Pages <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="total_pages" value="{{ old('total_pages', $article->total_pages) }}" min="1" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Publication Year <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <input type="number" name="publication_year" value="{{ old('publication_year', $article->publication_year ?? date('Y')) }}"
                           min="1900" max="{{ date('Y') + 1 }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">
                </div>
            </div>

            {{-- Current files --}}
            <div class="border-t border-gray-200 pt-5 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Document File (PDF)
                    </label>
                    @if($article->file_path)
                        <div class="mb-2 flex items-center gap-2 text-sm text-emerald-700 bg-emerald-50 px-3 py-2 rounded-lg">
                            <i class="ti ti-file-pdf"></i>
                            <span>Current PDF uploaded</span>
                            <a href="{{ $article->file_url }}" target="_blank"
                               class="ml-auto text-xs text-emerald-600 hover:underline">View</a>
                        </div>
                    @endif
                    <input type="file" name="file" accept=".pdf"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-jlibrary-50 file:text-jlibrary-700 hover:file:bg-jlibrary-100">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current PDF · Max 50MB</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cover Image <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    @if($article->cover_image)
                        <div class="mb-2">
                            <img src="{{ $article->cover_url }}" alt="Current cover"
                                 class="w-20 h-24 object-cover rounded-lg border border-gray-200">
                            <p class="text-xs text-gray-500 mt-1">Current cover</p>
                        </div>
                    @endif
                    <input type="file" name="cover_image" accept="image/*"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-jlibrary-50 file:text-jlibrary-700 hover:file:bg-jlibrary-100">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current cover</p>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-5 flex flex-wrap gap-3">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-jlibrary-600 to-purple-700 hover:from-jlibrary-700 hover:to-purple-800 text-white font-semibold px-6 py-3 rounded-lg shadow-sm hover:shadow-md transition">
                    <i class="ti ti-device-floppy"></i> Save Changes
                </button>
                <a href="{{ route('articles.show', $article) }}"
                   class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection