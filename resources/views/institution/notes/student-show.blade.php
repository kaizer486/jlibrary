@extends('layouts.librarian')

@section('title', $note->title)
@section('page-title', $note->title)

@section('content')

<div class="max-w-4xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.notes.my') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to My Notes
        </a>
    </div>

    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 1rem; overflow: hidden;">

        <div style="padding: 1.25rem 1.5rem; background: #faf8f5; border-bottom: 1px solid #e5e7eb;">
            <h1 style="font-size: 1.25rem; font-weight: 700; color: #1a1a2e; margin: 0;">{{ $note->title }}</h1>
            <p style="color: #6b7280; font-size: 0.85rem; margin: 0.3rem 0 0 0;">
                @if($note->topic)
                    <i class="ti ti-tag"></i> {{ $note->topic }} ·
                @endif
                <i class="ti ti-user"></i> {{ $note->instructor?->full_name ?? 'Unknown instructor' }}
                · {{ $note->published_at?->format('M d, Y') }}
            </p>
        </div>

        <div style="padding: 1.5rem;">
            @if($note->description)
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="font-size: 0.75rem; font-weight: 700; color: #6b7280; text-transform: uppercase; margin: 0 0 0.4rem 0;">Description</h3>
                    <p style="color: #374151; font-size: 0.9rem; margin: 0; line-height: 1.6;">{{ $note->description }}</p>
                </div>
            @endif

            @if($note->references)
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="font-size: 0.75rem; font-weight: 700; color: #6b7280; text-transform: uppercase; margin: 0 0 0.4rem 0;">References</h3>
                    <p style="color: #374151; font-size: 0.9rem; margin: 0; line-height: 1.6; white-space: pre-line;">{{ $note->references }}</p>
                </div>
            @endif

            <h3 style="font-size: 0.75rem; font-weight: 700; color: #6b7280; text-transform: uppercase; margin: 0 0 0.75rem 0;">
                Files ({{ $note->files->count() }})
            </h3>

            @if($note->files->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @foreach($note->files as $file)
                        <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; background: #faf8f5; border: 1px solid #e5e7eb; border-radius: 0.6rem;">
                            <div style="width: 40px; height: 40px; border-radius: 8px; background: {{ $file->file_color }}15; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="ti {{ $file->file_icon }}" style="font-size: 1.25rem; color: {{ $file->file_color }};"></i>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <p style="font-weight: 600; color: #1a1a2e; font-size: 0.85rem; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $file->file_name }}
                                </p>
                                <p style="color: #6b7280; font-size: 0.7rem; margin: 0;">
                                    {{ strtoupper($file->file_type) }} · {{ $file->file_size_human }}
                                </p>
                            </div>
                            @if($note->allow_downloads)
                                <a href="{{ route('institution.notes.my.file', [$note->id, $file->id]) }}"
                                   style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.45rem 0.85rem; background: #0891b2; color: white; border-radius: 0.4rem; font-weight: 600; font-size: 0.75rem; text-decoration: none;">
                                    <i class="ti ti-download"></i> Download
                                </a>
                            @else
                                <span style="color: #9ca3af; font-size: 0.75rem;">View only</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: #9ca3af; font-size: 0.85rem;">No files attached.</p>
            @endif
        </div>
    </div>
</div>

@endsection