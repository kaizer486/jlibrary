@extends('layouts.instructor')

@section('title', 'Upload Note')

@section('content')

<div class="max-w-2xl mx-auto py-4">

    <div class="mb-4">
        <a href="{{ route('instructor.notes.index') }}" class="text-cyan-600 hover:text-cyan-700 text-sm font-medium">
            <i class="ti ti-arrow-left"></i> Back to My Notes
        </a>
    </div>

    <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-lg p-6">

        <h2 class="text-xl font-bold text-slate-800 mb-6">Upload New Note</h2>

        <form method="POST" action="{{ route('instructor.notes.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none"
                       placeholder="e.g. Biology Chapter 3 Notes">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}"
                       class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none"
                       placeholder="e.g. Biology, Mathematics">
                @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none"
                          placeholder="Brief description of what this note covers">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">File *</label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx"
                       class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none bg-slate-50">
                <p class="text-xs text-slate-500 mt-1">Max 100 MB. Allowed: PDF, Word, PowerPoint, Excel.</p>
                @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-200">
                <button type="submit" class="flex-1 bg-gradient-to-r from-cyan-600 to-blue-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium">
                    <i class="ti ti-upload"></i> Upload Note
                </button>
                <a href="{{ route('instructor.notes.index') }}" class="px-4 py-2.5 border-2 border-slate-200 rounded-lg text-sm text-slate-600">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection