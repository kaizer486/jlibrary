@extends('layouts.instructor')

@section('title', 'Edit Note')

@section('content')

<div class="max-w-2xl mx-auto py-4">

    <div class="mb-4">
        <a href="{{ route('instructor.notes.index') }}" class="text-cyan-600 hover:text-cyan-700 text-sm font-medium">
            <i class="ti ti-arrow-left"></i> Back to My Notes
        </a>
    </div>

    <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-lg p-6">

        <h2 class="text-xl font-bold text-slate-800 mb-6">Edit Note</h2>

        <form method="POST" action="{{ route('instructor.notes.update', $note) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $note->title) }}" required
                       class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Subject</label>
                <input type="text" name="subject" value="{{ old('subject', $note->subject) }}"
                       class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none">
                @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none">{{ old('description', $note->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Current File</label>
                <div class="flex items-center gap-2 p-2 bg-slate-50 rounded-lg border border-slate-200">
                    <i class="ti {{ $note->file_icon }} text-lg" style="color: {{ $note->file_color }};"></i>
                    <span class="text-sm text-slate-700 flex-1 truncate">{{ $note->file_name }}</span>
                    <span class="text-xs text-slate-500">{{ $note->file_size_human }}</span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Replace File (optional)</label>
                <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx"
                       class="w-full px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none bg-slate-50">
                <p class="text-xs text-slate-500 mt-1">Leave empty to keep the current file.</p>
                @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-200">
                <button type="submit" class="flex-1 bg-gradient-to-r from-cyan-600 to-blue-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium">
                    <i class="ti ti-device-floppy"></i> Save Changes
                </button>
                <a href="{{ route('instructor.notes.index') }}" class="px-4 py-2.5 border-2 border-slate-200 rounded-lg text-sm text-slate-600">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection