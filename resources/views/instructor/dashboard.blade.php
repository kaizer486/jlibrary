@extends('layouts.instructor')

@section('title', 'Dashboard')

@section('content')

<div style="max-width: 1280px; margin: 0 auto; padding: 1.5rem 1rem;">

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- WELCOME                                                     --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <div>
                <h1 style="font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="ti ti-school" style="color: #0891b2;"></i>
                    Welcome, {{ auth()->user()->full_name }}
                </h1>
                <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
                    {{ $institution->name }}
                    @if(auth()->user()->position)
                        · {{ ucfirst(auth()->user()->position) }}
                    @endif
                </p>
            </div>
            <a href="{{ route('instructor.notes.create') }}"
               style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.7rem 1.5rem; background: #0891b2; color: white; border-radius: 8px; font-weight: 700; font-size: 0.875rem; text-decoration: none;">
                <i class="ti ti-cloud-upload"></i> Upload Material
            </a>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- STAT CARDS                                                  --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.15rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfeff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-files" style="color: #0891b2; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; line-height: 1.1;">{{ $stats['my_notes'] }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Total Uploads</p>
            </div>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.15rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfdf5; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-eye-check" style="color: #10b981; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #065f46; margin: 0; line-height: 1.1;">{{ $stats['published'] }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Published</p>
            </div>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.15rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #fef3c7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-file-pencil" style="color: #d97706; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #d97706; margin: 0; line-height: 1.1;">{{ $stats['drafts'] }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Drafts</p>
            </div>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.15rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ede9fe; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-download" style="color: #7c3aed; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #5b21b6; margin: 0; line-height: 1.1;">{{ number_format($stats['total_downloads']) }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Downloads</p>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- MAIN GRID — Recent uploads (left) + Quick panel (right)    --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem;">
      

        {{-- Left: Recent uploads --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">

            <div style="padding: 1rem 1.5rem; border-bottom: 1px solid #e5e7eb; display: flex; align-items: center; justify-content: space-between; background: #fafbfc;">
                <h2 style="font-size: 1rem; font-weight: 700; color: #111827; margin: 0; display: flex; align-items: center; gap: 0.4rem;">
                    <i class="ti ti-clock" style="color: #0891b2;"></i> Recent Uploads
                </h2>
                <a href="{{ route('instructor.notes.index') }}"
                   style="font-size: 0.8rem; font-weight: 600; color: #0891b2; text-decoration: none;">
                    View All →
                </a>
            </div>

            @if($recentNotes->count() > 0)
                <table style="width: 100%; font-size: 0.85rem; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f9fafb; text-align: left; border-bottom: 1px solid #e5e7eb;">
                            <th style="padding: 0.65rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Material</th>
                            <th style="padding: 0.65rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Type</th>
                            <th style="padding: 0.65rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Status</th>
                            <th style="padding: 0.65rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentNotes as $note)
                            <tr style="border-bottom: 1px solid #f3f4f6;">
                                <td style="padding: 0.75rem 1rem; max-width: 300px;">
                                    <p style="font-weight: 600; color: #111827; margin: 0; font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $note->title }}">
                                        {{ $note->title }}
                                    </p>
                                    @php
                                        $p = $note->placements->first();
                                    @endphp
                                    @if($p)
                                        <p style="color: #6b7280; font-size: 0.7rem; margin: 0.1rem 0 0 0;">
                                            @if($p->subject)
                                                {{ $p->subject->code }} ·
                                            @endif
                                            Y{{ $p->year_of_study }} · S{{ $p->semester }}
                                            @if($note->placements->count() > 1)
                                                <span style="color: #0891b2; font-weight: 600;">+{{ $note->placements->count() - 1 }}</span>
                                            @endif
                                        </p>
                                    @endif
                                </td>
                                <td style="padding: 0.75rem 1rem;">
                                    <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 6px; font-size: 0.65rem; font-weight: 600; background: #ecfeff; color: #0891b2; white-space: nowrap;">
                                        {{ $note->material_type_label }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem 1rem;">
                                    @if($note->status === 'published')
                                        <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; background: #d1fae5; color: #065f46;">
                                            <i class="ti ti-check" style="font-size: 0.65rem;"></i> Published
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; background: #fef3c7; color: #92400e;">
                                            <i class="ti ti-file" style="font-size: 0.65rem;"></i> Draft
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 0.75rem 1rem; text-align: right;">
                                    <a href="{{ route('instructor.notes.edit', $note) }}"
                                       style="color: #2563eb; text-decoration: none; font-size: 0.75rem; font-weight: 600;">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="padding: 3rem 1rem; text-align: center;">
                    <i class="ti ti-file-off" style="font-size: 2.5rem; color: #d1d5db; display: block; margin-bottom: 0.75rem;"></i>
                    <p style="color: #6b7280; font-size: 0.9rem; margin: 0 0 1rem 0;">You haven't uploaded any materials yet.</p>
                    <a href="{{ route('instructor.notes.create') }}"
                       style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.6rem 1.25rem; background: #0891b2; color: white; border-radius: 8px; font-weight: 600; font-size: 0.85rem; text-decoration: none;">
                        <i class="ti ti-cloud-upload"></i> Upload Your First Material
                    </a>
                </div>
            @endif
        </div>

        {{-- Right: Quick panel --}}
        <div style="display: flex; flex-direction: column; gap: 1rem;">

            {{-- Breakdown by type --}}
            @if(count($byType) > 0)
                <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.25rem;">
                    <h3 style="font-size: 0.9rem; font-weight: 700; color: #111827; margin: 0 0 1rem 0; display: flex; align-items: center; gap: 0.4rem;">
                        <i class="ti ti-chart-pie" style="color: #0891b2;"></i> Uploads by Type
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                        @php
                            $typeLabels = [
                                'lecture_notes' => 'Lecture Notes',
                                'reference' => 'Reference',
                                'past_papers' => 'Past Papers',
                                'assignments' => 'Assignments',
                                'practical_manuals' => 'Practical',
                                'tutorials' => 'Tutorials',
                                'revision' => 'Revision',
                                'presentations' => 'Presentations',
                                'other' => 'Other',
                            ];
                            $maxCount = max($byType) ?: 1;
                        @endphp
                        @foreach($byType as $type => $count)
                            <div>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.25rem;">
                                    <span style="font-size: 0.75rem; color: #4b5563; font-weight: 500;">
                                        {{ $typeLabels[$type] ?? ucfirst($type) }}
                                    </span>
                                    <span style="font-size: 0.75rem; color: #111827; font-weight: 700;">
                                        {{ $count }}
                                    </span>
                                </div>
                                <div style="height: 5px; background: #e5e7eb; border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; width: {{ round(($count / $maxCount) * 100) }}%; background: #0891b2; border-radius: 3px;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- My Subjects --}}
            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.25rem;">
                <h3 style="font-size: 0.9rem; font-weight: 700; color: #111827; margin: 0 0 1rem 0; display: flex; align-items: center; gap: 0.4rem;">
                    <i class="ti ti-book" style="color: #0891b2;"></i> My Subjects
                    <span style="font-size: 0.7rem; font-weight: 600; color: #6b7280; margin-left: auto;">{{ $mySubjects->count() }} total</span>
                </h3>

                @if($mySubjects->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        @foreach($mySubjects->take(6) as $subject)
                            <div style="padding: 0.6rem 0.75rem; background: #f9fafb; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                                <div style="min-width: 0;">
                                    <p style="font-size: 0.8rem; font-weight: 600; color: #111827; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $subject->name }}
                                    </p>
                                    <p style="font-size: 0.7rem; color: #6b7280; margin: 0.1rem 0 0 0;">
                                        {{ $subject->code }} · Y{{ $subject->year_of_study }} S{{ $subject->semester }}
                                        @if($subject->programme)
                                            · {{ $subject->programme->code }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        @if($mySubjects->count() > 6)
                            <p style="font-size: 0.7rem; color: #6b7280; text-align: center; margin: 0.5rem 0 0 0;">
                                + {{ $mySubjects->count() - 6 }} more
                            </p>
                        @endif
                    </div>
                @else
                    <div style="text-align: center; padding: 1.5rem 0.5rem;">
                        <i class="ti ti-book-off" style="font-size: 1.75rem; color: #d1d5db; display: block; margin-bottom: 0.5rem;"></i>
                        <p style="color: #6b7280; font-size: 0.8rem; margin: 0;">
                            No subjects assigned yet. Contact your institution administrator.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection