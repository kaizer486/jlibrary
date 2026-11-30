@extends('layouts.app')

@section('title', 'Publish an Article or Research')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <div class="mb-5">
        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1.5 text-jlibrary-600 hover:text-jlibrary-700 text-sm font-medium">
            <i class="ti ti-arrow-left"></i> Back to Articles & Research
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-jlibrary-600 to-purple-700 px-6 py-5 text-white">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <i class="ti ti-cloud-upload"></i> Publish an Article or Research
            </h1>
            <p class="text-white/80 text-sm mt-1">
                Free to publish. Free to read. Visible to everyone on JLIBRARY.
            </p>
        </div>

        {{-- Errors --}}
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

        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Document Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="e.g., The Impact of AI on Rural Healthcare in Tanzania"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Description
                </label>
                <textarea name="description" rows="4"
                          placeholder="A short summary of what your article covers..."
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">{{ old('description') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Helps readers understand what your document is about before opening it.</p>
            </div>

            {{-- Category --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Category <span class="text-gray-400 font-normal">(optional)</span>
                </label>
                <select name="category" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 bg-white">
                    <option value="">— No category —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Pick one if it fits — leave empty if not sure.</p>
            </div>

            {{-- Page count + Year (side by side) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Total Pages <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="total_pages" value="{{ old('total_pages') }}" min="1" required
                           placeholder="e.g., 24"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Publication Year <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <input type="number" name="publication_year" value="{{ old('publication_year', date('Y')) }}"
                           min="1900" max="{{ date('Y') + 1 }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-jlibrary-500 focus:border-transparent">
                </div>
            </div>

            {{-- Document file --}}
            <div class="border-t border-gray-200 pt-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Document File (PDF) <span class="text-red-500">*</span>
                </label>
                <input type="file" name="file" accept=".pdf" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-jlibrary-50 file:text-jlibrary-700 hover:file:bg-jlibrary-100">
                <p class="text-xs text-gray-500 mt-1">Max 50MB · PDF only</p>
            </div>

            {{-- Cover image (optional) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Cover Image <span class="text-gray-400 font-normal">(optional)</span>
                </label>
                <input type="file" name="cover_image" accept="image/*"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-jlibrary-50 file:text-jlibrary-700 hover:file:bg-jlibrary-100">
                <p class="text-xs text-gray-500 mt-1">Max 5MB · JPG, PNG, WEBP. Leave empty for a default cover.</p>
            </div>

            {{-- Submit --}}
            <div class="border-t border-gray-200 pt-5 flex flex-wrap gap-3">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-jlibrary-600 to-purple-700 hover:from-jlibrary-700 hover:to-purple-800 text-white font-semibold px-6 py-3 rounded-lg shadow-sm hover:shadow-md transition">
                    <i class="ti ti-cloud-upload"></i> Publish Article
                </button>
                <a href="{{ route('articles.index') }}"
                   class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
                    Cancel
                </a>
            </div>

            <p class="text-xs text-gray-500 text-center pt-2">
                By publishing, you confirm you own the rights to this document or have permission to share it.
                Your article will be publicly visible immediately.
            </p>
        </form>
    </div>
</div>
@endsection