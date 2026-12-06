@extends('layouts.instructor')

@section('title', 'My Notes')

@section('content')

<div class="max-w-6xl mx-auto py-4">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-slate-800">My Uploaded Notes</h2>
        <a href="{{ route('instructor.notes.create') }}" class="bg-gradient-to-r from-cyan-600 to-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-1">
            <i class="ti ti-plus"></i> Upload Note
        </a>
    </div>

    <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-md p-4 mb-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or subject..."
                   class="flex-1 px-3 py-2 border-2 border-slate-200 rounded-lg text-sm focus:border-cyan-500 outline-none">
            <button type="submit" class="bg-cyan-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                <i class="ti ti-search"></i> Filter
            </button>
            @if(request('search'))
                <a href="{{ route('instructor.notes.index') }}" class="border-2 border-slate-200 px-4 py-2 rounded-lg text-sm text-slate-600">
                    Clear
                </a>
            @endif
        </form>
    </div>

    @if($notes->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($notes as $note)
                <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-md hover:shadow-lg transition p-5">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background: {{ $note->file_color }}20;">
                            <i class="ti {{ $note->file_icon }} text-xl" style="color: {{ $note->file_color }};"></i>
                        </div>
                        <span class="text-xs font-semibold uppercase px-2 py-0.5 rounded-full" style="background: {{ $note->file_color }}20; color: {{ $note->file_color }};">
                            {{ $note->file_type }}
                        </span>
                    </div>

                    <h3 class="font-semibold text-slate-800 text-sm mb-1 line-clamp-2">{{ $note->title }}</h3>
                    @if($note->subject)
                        <p class="text-xs text-slate-500 mb-2">{{ $note->subject }}</p>
                    @endif
                    @if($note->description)
                        <p class="text-xs text-slate-600 mb-3 line-clamp-2">{{ $note->description }}</p>
                    @endif

                    <div class="flex items-center justify-between text-xs text-slate-500 mb-3">
                        <span>{{ $note->file_size_human }}</span>
                        <span><i class="ti ti-download"></i> {{ $note->downloads }}</span>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('instructor.notes.edit', $note) }}" class="flex-1 text-center px-3 py-1.5 bg-cyan-50 text-cyan-700 rounded-lg text-xs font-medium hover:bg-cyan-100">
                            <i class="ti ti-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('instructor.notes.destroy', $note) }}" onsubmit="return confirm('Delete this note?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg text-xs font-medium hover:bg-red-100">
                                <i class="ti ti-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $notes->links() }}</div>
    @else
        <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-md p-12 text-center">
            <i class="ti ti-file-text text-5xl text-slate-300 block mb-3"></i>
            <h3 class="text-lg font-semibold text-slate-600 mb-1">No Notes Yet</h3>
            <p class="text-slate-400 text-sm mb-4">Upload your first note to share with students.</p>
            <a href="{{ route('instructor.notes.create') }}" class="inline-block bg-gradient-to-r from-cyan-600 to-blue-600 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Upload Note
            </a>
        </div>
    @endif
</div>

@endsection