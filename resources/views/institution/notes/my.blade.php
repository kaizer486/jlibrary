@extends('layouts.librarian')

@section('title', 'My Notes')
@section('page-title', 'My Notes')

@section('content')

<div class="max-w-6xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <h1 style="font-size: 1.25rem; font-weight: 700; color: #1a1a2e; margin: 0;">
            <i class="ti ti-notebook"></i> My Notes
        </h1>
        <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
            Learning materials for your academic group
            @if($hasInfo && $institution->usesProgrammeHierarchy())
                — <strong>{{ $user->programme?->code ?? '' }} · Year {{ $user->year_of_study }} · Semester {{ $user->current_semester }}</strong>
            @endif
        </p>
    </div>

    {{-- Missing enrollment info --}}
    @if(!$hasInfo)
        <div style="background: #fef3c7; border: 1px solid #fde68a; border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 1.5rem;">
            <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                <i class="ti ti-alert-triangle" style="color: #d97706; font-size: 1.5rem;"></i>
                <div>
                    <h3 style="font-size: 1rem; font-weight: 700; color: #92400e; margin: 0 0 0.5rem 0;">
                        Your academic info is incomplete
                    </h3>
                    <p style="color: #92400e; font-size: 0.875rem; margin: 0;">
                        @if($institution->usesProgrammeHierarchy())
                            Please ask your institution admin to fill in your <strong>programme</strong>, <strong>year of study</strong> and <strong>semester</strong>.
                        @else
                            Please ask your institution admin to fill in your <strong>class / level</strong>.
                        @endif
                        Once done, your notes will appear here automatically.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- No notes yet --}}
    @if($hasInfo && $grouped->isEmpty())
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 3rem; text-align: center;">
            <i class="ti ti-notebook" style="font-size: 3rem; color: #d1d5db; display: block; margin-bottom: 1rem;"></i>
            <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin: 0 0 0.4rem 0;">
                No notes have been published for your subjects yet.
            </h3>
            <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">
                Once your teachers publish materials, they will appear here.
            </p>
        </div>
    @endif

    {{-- Grouped notes --}}
    @if($grouped->isNotEmpty())
        @foreach($grouped as $subjectName => $subjectNotes)
            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.05rem; font-weight: 700; color: #1a1a2e; margin: 0 0 0.75rem 0; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="ti ti-book" style="color: #db570a;"></i>
                    {{ $subjectName }}
                    <span style="background: #ecfeff; color: #0891b2; padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.7rem;">
                        {{ $subjectNotes->count() }}
                    </span>
                </h2>

                @foreach($subjectNotes as $note)
                    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 1rem 1.25rem; margin-bottom: 0.75rem;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 200px;">
                                <h3 style="font-size: 1rem; font-weight: 700; color: #1a1a2e; margin: 0;">
                                    {{ $note->title }}
                                </h3>
                                @if($note->topic)
                                    <p style="color: #6b7280; font-size: 0.8rem; margin: 0.15rem 0 0 0;">
                                        <i class="ti ti-tag" style="font-size: 0.75rem;"></i> {{ $note->topic }}
                                    </p>
                                @endif
                                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.4rem 0 0 0;">
                                    <i class="ti ti-user"></i>
                                    {{ $note->instructor?->full_name ?? 'Unknown instructor' }}
                                    · {{ $note->published_at?->format('M d, Y') }}
                                </p>
                            </div>
                            <a href="{{ route('institution.notes.my.show', $note->id) }}"
                               style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.55rem 1rem; background: #db570a; color: white; border-radius: 0.5rem; font-weight: 600; font-size: 0.8rem; text-decoration: none; white-space: nowrap;">
                                <i class="ti ti-eye"></i> Open
                            </a>
                        </div>

                        @if($note->files->count() > 0)
                            <div style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid #f3f4f6;">
                                <p style="color: #6b7280; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; margin: 0 0 0.4rem 0;">
                                    Files ({{ $note->files->count() }})
                                </p>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                                    @foreach($note->files as $file)
                                        <span style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.3rem 0.6rem; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.4rem; font-size: 0.72rem; color: #374151;">
                                            <i class="ti {{ $file->file_icon }}" style="color: {{ $file->file_color }};"></i>
                                            {{ Str::limit($file->file_name, 24) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif
</div>

@endsection