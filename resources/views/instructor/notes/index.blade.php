@extends('layouts.instructor')

@section('title', 'My Uploaded Notes')

@section('content')

<div style="max-width: 1280px; margin: 0 auto; padding: 1.5rem 1rem;">

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- HEADER                                                      --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
        <div>
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <i class="ti ti-files" style="color: #0891b2;"></i>
                My Uploaded Notes
            </h1>
            <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
                All materials you have uploaded to {{ $institution->name }}.
            </p>
        </div>
        <a href="{{ route('instructor.notes.create') }}"
           style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.65rem 1.35rem; background: #0891b2; color: white; border-radius: 8px; font-weight: 700; font-size: 0.875rem; text-decoration: none;">
            <i class="ti ti-cloud-upload"></i> Upload New Material
        </a>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 0.9rem 1.25rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; color: #065f46; font-size: 0.875rem;">
            <i class="ti ti-check-circle" style="color: #10b981; font-size: 1.15rem;"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 0.9rem 1.25rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; color: #991b1b; font-size: 0.875rem;">
            <i class="ti ti-alert-circle" style="color: #dc2626; font-size: 1.15rem;"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- STAT CARDS                                                  --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.1rem 1.25rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfeff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-file-text" style="color: #0891b2; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; line-height: 1.1;">{{ $stats['total'] }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Total Uploads</p>
            </div>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.1rem 1.25rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfdf5; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-eye-check" style="color: #10b981; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #065f46; margin: 0; line-height: 1.1;">{{ $stats['published'] }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Published</p>
            </div>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.1rem 1.25rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #fef3c7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-file-pencil" style="color: #d97706; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #d97706; margin: 0; line-height: 1.1;">{{ $stats['drafts'] }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Drafts</p>
            </div>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.1rem 1.25rem; display: flex; align-items: center; gap: 0.9rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ede9fe; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="ti ti-download" style="color: #7c3aed; font-size: 1.35rem;"></i>
            </div>
            <div>
                <p style="font-size: 1.5rem; font-weight: 800; color: #5b21b6; margin: 0; line-height: 1.1;">{{ number_format($stats['downloads']) }}</p>
                <p style="color: #6b7280; font-size: 0.75rem; margin: 0.1rem 0 0 0;">Total Downloads</p>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- FILTERS                                                     --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1rem; margin-bottom: 1.25rem;">
        <form method="GET" style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: stretch;">
            <div style="flex: 1 1 260px; min-width: 200px; position: relative;">
                <i class="ti ti-search" style="position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 1rem; pointer-events: none;"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by title or topic..."
                       style="width: 100%; padding: 0.6rem 1rem 0.6rem 2.5rem; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 0.875rem; outline: none;">
            </div>

            <select name="status" style="padding: 0.6rem 2rem 0.6rem 0.9rem; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 0.875rem; cursor: pointer;">
                <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>All Statuses</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Drafts</option>
            </select>

            <select name="material_type" style="padding: 0.6rem 2rem 0.6rem 0.9rem; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 0.875rem; cursor: pointer;">
                <option value="all" {{ request('material_type', 'all') == 'all' ? 'selected' : '' }}>All Types</option>
                <option value="lecture_notes" {{ request('material_type') == 'lecture_notes' ? 'selected' : '' }}>Lecture Notes</option>
                <option value="reference" {{ request('material_type') == 'reference' ? 'selected' : '' }}>Reference Materials</option>
                <option value="past_papers" {{ request('material_type') == 'past_papers' ? 'selected' : '' }}>Past Papers</option>
                <option value="assignments" {{ request('material_type') == 'assignments' ? 'selected' : '' }}>Assignments</option>
                <option value="practical_manuals" {{ request('material_type') == 'practical_manuals' ? 'selected' : '' }}>Practical Manuals</option>
                <option value="tutorials" {{ request('material_type') == 'tutorials' ? 'selected' : '' }}>Tutorials</option>
                <option value="revision" {{ request('material_type') == 'revision' ? 'selected' : '' }}>Revision</option>
                <option value="presentations" {{ request('material_type') == 'presentations' ? 'selected' : '' }}>Presentations</option>
                <option value="other" {{ request('material_type') == 'other' ? 'selected' : '' }}>Other</option>
            </select>

            <button type="submit" style="padding: 0.6rem 1.25rem; background: #0891b2; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 0.875rem; cursor: pointer;">
                <i class="ti ti-filter"></i> Apply
            </button>

            @if(request()->anyFilled(['search', 'status', 'material_type']) && (request('status') !== 'all' || request('material_type') !== 'all'))
                <a href="{{ route('instructor.notes.index') }}" style="padding: 0.6rem 1rem; background: #f9fafb; color: #6b7280; border: 1px solid #e5e7eb; border-radius: 8px; font-weight: 500; font-size: 0.875rem; text-decoration: none; display: inline-flex; align-items: center;">
                    <i class="ti ti-x"></i> Clear
                </a>
            @endif
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- TABLE                                                       --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    @if($notes->count() > 0)
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">
            <div style="overflow-x: auto;">
                <table style="width: 100%; font-size: 0.85rem; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f9fafb; text-align: left; border-bottom: 1px solid #e5e7eb;">
                            <th style="padding: 0.85rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Material</th>
                            <th style="padding: 0.85rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Type</th>
                            <th style="padding: 0.85rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Uploaded</th>
                            <th style="padding: 0.85rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                            <th style="padding: 0.85rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; text-align: center;">Downloads</th>
                            <th style="padding: 0.85rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notes as $note)
                            <tr style="border-bottom: 1px solid #f3f4f6;">
                                <td style="padding: 0.85rem 1rem; max-width: 380px;">
                                    <div style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                        <div style="width: 34px; height: 34px; border-radius: 8px; background: {{ $note->file_color }}15; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <i class="ti {{ $note->file_icon }}" style="color: {{ $note->file_color }}; font-size: 1rem;"></i>
                                        </div>
                                        <div style="min-width: 0;">
                                            <p style="font-weight: 700; color: #111827; margin: 0; font-size: 0.875rem; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $note->title }}">
                                                {{ $note->title }}
                                            </p>
                                            @php
                                                $placementSummary = $note->placements->map(function ($p) {
                                                    $subject = $p->subject ? $p->subject->code : '—';
                                                    return $subject;
                                                })->unique()->take(3)->implode(', ');

                                                $firstPlacement = $note->placements->first();
                                                $contextLine = '';
                                                if ($firstPlacement) {
                                                    $parts = [];
                                                    if ($firstPlacement->programme) {
                                                        $parts[] = $firstPlacement->programme->code;
                                                    }
                                                    $parts[] = 'Year ' . $firstPlacement->year_of_study;
                                                    $parts[] = 'Sem ' . $firstPlacement->semester;
                                                    $contextLine = implode(' · ', $parts);
                                                }
                                            @endphp
                                            <p style="color: #6b7280; font-size: 0.7rem; margin: 0.15rem 0 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                @if($note->placements->count() > 0)
                                                    {{ $contextLine }} · {{ $placementSummary }}
                                                    @if($note->placements->count() > 1)
                                                        <span style="color: #0891b2; font-weight: 600;">+{{ $note->placements->count() - 1 }} more</span>
                                                    @endif
                                                @else
                                                    <span style="color: #d1d5db;">No academic group</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 0.85rem 1rem;">
                                    <span style="display: inline-block; padding: 0.2rem 0.55rem; border-radius: 6px; font-size: 0.7rem; font-weight: 600; background: #ecfeff; color: #0891b2; white-space: nowrap;">
                                        {{ $note->material_type_label }}
                                    </span>
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #6b7280; font-size: 0.8rem; white-space: nowrap;">
                                    {{ $note->created_at->format('M d, Y') }}
                                </td>
                                <td style="padding: 0.85rem 1rem;">
                                    @if($note->status === 'published')
                                        <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.2rem 0.55rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 700; background: #d1fae5; color: #065f46; white-space: nowrap;">
                                            <i class="ti ti-check" style="font-size: 0.7rem;"></i> Published
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.2rem 0.55rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 700; background: #fef3c7; color: #92400e; white-space: nowrap;">
                                            <i class="ti ti-file" style="font-size: 0.7rem;"></i> Draft
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 0.85rem 1rem; text-align: center; color: #4b5563; font-size: 0.8rem;">
                                    <span style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                        <i class="ti ti-download" style="color: #9ca3af; font-size: 0.85rem;"></i>
                                        {{ number_format($note->downloads) }}
                                    </span>
                                </td>
                                <td style="padding: 0.85rem 1rem; text-align: right;">
                                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.25rem;">
                                        <a href="{{ route('instructor.notes.edit', $note) }}"
                                           title="Edit"
                                           style="padding: 0.35rem; color: #2563eb; text-decoration: none; border-radius: 6px;">
                                            <i class="ti ti-edit" style="font-size: 1rem;"></i>
                                        </a>

                                        <form method="POST" action="{{ route('instructor.notes.toggle-publish', $note) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" title="{{ $note->status === 'published' ? 'Move to Draft' : 'Publish' }}"
                                                    style="padding: 0.35rem; color: {{ $note->status === 'published' ? '#d97706' : '#10b981' }}; background: none; border: none; cursor: pointer; border-radius: 6px;">
                                                <i class="ti {{ $note->status === 'published' ? 'ti-eye-off' : 'ti-eye' }}" style="font-size: 1rem;"></i>
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('instructor.notes.destroy', $note) }}"
                                              onsubmit="return confirm('Delete this note permanently?')"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete"
                                                    style="padding: 0.35rem; color: #dc2626; background: none; border: none; cursor: pointer; border-radius: 6px;">
                                                <i class="ti ti-trash" style="font-size: 1rem;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $notes->appends(request()->query())->links() }}
        </div>
    @else
        {{-- Empty state --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 4rem 2rem; text-align: center;">
            <div style="width: 72px; height: 72px; margin: 0 auto 1.25rem; background: #f9fafb; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="ti ti-file-off" style="font-size: 2rem; color: #d1d5db;"></i>
            </div>
            <h3 style="font-size: 1.15rem; font-weight: 700; color: #374151; margin: 0 0 0.4rem 0;">
                @if(request()->anyFilled(['search', 'status', 'material_type']))
                    No notes match your filters
                @else
                    No notes uploaded yet
                @endif
            </h3>
            <p style="color: #9ca3af; font-size: 0.875rem; margin: 0 0 1.5rem 0;">
                @if(request()->anyFilled(['search', 'status', 'material_type']))
                    Try a different search term or clear the filters.
                @else
                    Upload your first learning material to share with your students.
                @endif
            </p>
            @if(request()->anyFilled(['search', 'status', 'material_type']))
                <a href="{{ route('instructor.notes.index') }}"
                   style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.65rem 1.35rem; background: white; border: 1px solid #d1d5db; color: #374151; border-radius: 8px; font-weight: 600; font-size: 0.875rem; text-decoration: none;">
                    <i class="ti ti-refresh"></i> Clear Filters
                </a>
            @else
                <a href="{{ route('instructor.notes.create') }}"
                   style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.65rem 1.35rem; background: #0891b2; color: white; border-radius: 8px; font-weight: 700; font-size: 0.875rem; text-decoration: none;">
                    <i class="ti ti-cloud-upload"></i> Upload First Material
                </a>
            @endif
        </div>
    @endif

</div>

<style>
    /* Inline hover states using attribute selectors */
    a[title="Edit"]:hover,
    button[title="Edit"]:hover {
        background: #eff6ff !important;
    }
    button[title="Move to Draft"]:hover,
    button[title="Publish"]:hover {
        background: #fef3c7 !important;
    }
    button[title="Delete"]:hover {
        background: #fef2f2 !important;
    }

    /* Row hover */
    tbody tr:hover {
        background: #fafbfc;
    }
</style>

@endsection