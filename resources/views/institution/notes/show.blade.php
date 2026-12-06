@extends('layouts.library')

@section('title', $note->title . ' - Notes')

@section('content')

<div class="max-w-5xl mx-auto py-6">

    <div class="mb-4">
        <a href="{{ route('institution.notes.index') }}" class="text-orange-600 hover:text-orange-700 text-sm font-medium">
            <i class="ti ti-arrow-left"></i> Back to Notes
        </a>
    </div>

    <div class="glass-card p-8 mb-6">
        <div class="flex items-start gap-5">
            <div class="w-16 h-16 rounded-xl flex items-center justify-center flex-shrink-0" style="background: {{ $note->file_color }}22;">
                <i class="ti {{ $note->file_icon }} text-3xl" style="color: {{ $note->file_color }};"></i>
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-semibold uppercase px-2 py-0.5 rounded-full" style="background: {{ $note->file_color }}22; color: {{ $note->file_color }};">
                        {{ $note->file_type }}
                    </span>
                    <span class="text-xs text-slate-500">{{ $note->file_size_human }}</span>
                </div>

                <h1 class="text-2xl font-bold text-slate-800 mb-1">{{ $note->title }}</h1>
                @if($note->subject)
                    <p class="text-sm text-slate-500 mb-3">{{ $note->subject }}</p>
                @endif

                <div class="flex items-center gap-3 text-sm text-slate-600">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-cyan-100 flex items-center justify-center">
                            <span class="text-xs font-bold text-cyan-700">{{ substr($note->instructor->full_name ?? 'U', 0, 1) }}</span>
                        </div>
                        <span>{{ $note->instructor->full_name ?? 'Unknown' }}</span>
                    </div>
                    <span class="text-slate-400">·</span>
                    <span>{{ $note->created_at->format('M d, Y') }}</span>
                    <span class="text-slate-400">·</span>
                    <span><i class="ti ti-download"></i> {{ $note->downloads }} downloads</span>
                </div>
            </div>
        </div>

        @if($note->description)
            <div class="mt-6 pt-6 border-t border-slate-200">
                <h3 class="text-sm font-semibold text-slate-700 mb-2">Description</h3>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $note->description }}</p>
            </div>
        @endif

        <div class="mt-6 pt-6 border-t border-slate-200">
            <a href="{{ route('institution.notes.download', $note) }}" class="btn-library">
                <i class="ti ti-download"></i> Download {{ $note->file_name }}
            </a>
        </div>
    </div>

    @if($relatedNotes->count() > 0)
        <div class="glass-card p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">
                <i class="ti ti-files text-orange-500"></i> More from {{ $note->instructor->full_name ?? 'this instructor' }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($relatedNotes as $related)
                    <a href="{{ route('institution.notes.show', $related) }}" class="flex items-center gap-3 p-3 bg-white/70 rounded-lg border border-slate-200 hover:border-orange-300 transition">
                        <i class="ti {{ $related->file_icon }} text-2xl flex-shrink-0" style="color: {{ $related->file_color }};"></i>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $related->title }}</p>
                            <p class="text-xs text-slate-500">{{ $related->file_size_human }} · {{ $related->downloads }} downloads</p>
                        </div>
                    </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

@endsection