@extends('layouts.librarian')

@section('title', 'Subjects')
@section('page-title', 'Subjects')

@section('content')

<div class="max-w-7xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #1a1a2e; margin: 0;">Subjects & Modules</h2>
            <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">Manage the subjects taught in {{ $institution->name }}</p>
        </div>
        <a href="{{ route('institution.subjects.create') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; background: #db570a; color: white; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; text-decoration: none;">
            <i class="ti ti-plus"></i> Add Subject
        </a>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem; color: #065f46;">
            <i class="ti ti-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fef2f2; border: 1px solid #dc2626; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem; color: #991b1b;">
            <i class="ti ti-alert-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem;">
        <form method="GET" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or code..."
                   style="flex: 1; min-width: 180px; padding: 0.6rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">

            @if($institution->usesProgrammeHierarchy() && $programmes->count() > 0)
                <select name="programme_id" style="padding: 0.6rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                    <option value="">All Programmes</option>
                    @foreach($programmes as $p)
                        <option value="{{ $p->id }}" {{ request('programme_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            @endif

            <select name="year" style="padding: 0.6rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                <option value="">All Years</option>
                @for($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>Year {{ $i }}</option>
                @endfor
            </select>

            <select name="semester" style="padding: 0.6rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                <option value="">All Semesters</option>
                <option value="I" {{ request('semester') == 'I' ? 'selected' : '' }}>Semester I</option>
                <option value="II" {{ request('semester') == 'II' ? 'selected' : '' }}>Semester II</option>
            </select>

            <button type="submit" style="padding: 0.6rem 1.25rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; cursor: pointer;">
                <i class="ti ti-search"></i> Filter
            </button>

            @if(request()->anyFilled(['search', 'programme_id', 'year', 'semester']))
                <a href="{{ route('institution.subjects.index') }}" style="padding: 0.6rem 1rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; font-size: 0.875rem; text-decoration: none;">
                    <i class="ti ti-x"></i> Clear
                </a>
            @endif
        </form>
    </div>

    @if($subjects->count() > 0)
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; overflow: hidden;">
            <table style="width: 100%; font-size: 0.875rem; border-collapse: collapse;">
                <thead>
                    <tr style="background: #faf8f5; text-align: left; border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Code</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Name</th>
                        @if($institution->usesProgrammeHierarchy())
                            <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Programme</th>
                        @endif
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Year</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Semester</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Instructors</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Status</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.75rem 1rem; font-family: monospace; color: #4b5563;">{{ $subject->code }}</td>
                            <td style="padding: 0.75rem 1rem; font-weight: 600; color: #1f2937;">{{ $subject->name }}</td>
                            @if($institution->usesProgrammeHierarchy())
                                <td style="padding: 0.75rem 1rem; color: #4b5563;">{{ $subject->programme?->name ?? '—' }}</td>
                            @endif
                            <td style="padding: 0.75rem 1rem; color: #4b5563;">Year {{ $subject->year_of_study }}</td>
                            <td style="padding: 0.75rem 1rem; color: #4b5563;">Semester {{ $subject->semester }}</td>
                            <td style="padding: 0.75rem 1rem;">
                                <a href="{{ route('institution.subjects.assign', $subject) }}" style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: #ecfeff; color: #0891b2; text-decoration: none;">
                                    {{ $subject->instructors_count }} {{ Str::plural('instructor', $subject->instructors_count) }}
                                </a>
                            </td>
                            <td style="padding: 0.75rem 1rem;">
                                @if($subject->is_active)
                                    <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: #d1fae5; color: #065f46;">Active</span>
                                @else
                                    <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: #f3f4f6; color: #6b7280;">Inactive</span>
                                @endif
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: right;">
                                <a href="{{ route('institution.subjects.assign', $subject) }}" style="color: #0891b2; margin-right: 0.5rem; text-decoration: none;" title="Assign Instructors">
                                    <i class="ti ti-users"></i>
                                </a>
                                <a href="{{ route('institution.subjects.edit', $subject) }}" style="color: #2563eb; margin-right: 0.5rem; text-decoration: none;" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('institution.subjects.destroy', $subject) }}" onsubmit="return confirm('Delete {{ addslashes($subject->name) }}?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer;" title="Delete">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top: 1.5rem;">{{ $subjects->appends(request()->query())->links() }}</div>
    @else
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 3rem; text-align: center;">
            <i class="ti ti-book" style="font-size: 3rem; color: #d1d5db; display: block; margin-bottom: 1rem;"></i>
            <h3 style="font-size: 1.1rem; font-weight: 600; color: #6b7280;">No subjects found</h3>
            <p style="color: #9ca3af; font-size: 0.875rem;">{{ request()->anyFilled(['search', 'programme_id', 'year', 'semester']) ? 'Try a different filter or search term.' : 'Create your first subject to get started.' }}</p>
            <a href="{{ route('institution.subjects.create') }}" style="display: inline-block; margin-top: 1rem; padding: 0.6rem 1.25rem; background: #db570a; color: white; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; text-decoration: none;">
                <i class="ti ti-plus"></i> Add Subject
            </a>
        </div>
    @endif

</div>

@endsection