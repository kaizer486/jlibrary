@extends('layouts.librarian')

@section('title', 'Assign Instructors')
@section('page-title', 'Assign Instructors')

@section('content')

<div class="max-w-3xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.subjects.index') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Subjects
        </a>
    </div>

    <div style="background: white; border-radius: 1rem; border: 1px solid #e5e7eb; overflow: hidden;">
        <div style="padding: 1.25rem 1.5rem; background: #faf8f5; border-bottom: 1px solid #e5e7eb;">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: #1a1a2e; margin: 0;">
                <i class="ti ti-users"></i> Assign Instructors — {{ $subject->name }}
            </h3>
            <p style="color: #6b7280; font-size: 0.8rem; margin: 0.25rem 0 0 0;">
                {{ $subject->code }} · Year {{ $subject->year_of_study }} · Semester {{ $subject->semester }}
                @if($subject->programme) · {{ $subject->programme->name }} @endif
            </p>
        </div>

        <form method="POST" action="{{ route('institution.subjects.assign.update', $subject) }}" style="padding: 1.5rem;">
            @csrf

            @if($instructors->count() > 0)
                <p style="color: #6b7280; font-size: 0.85rem; margin-bottom: 1rem;">
                    <i class="ti ti-info-circle"></i> Check the instructors who teach this subject. They will be able to upload notes and materials for it.
                </p>

                <div style="background: #faf8f5; border: 1px solid #e5e7eb; border-radius: 0.5rem; overflow: hidden;">
                    @foreach($instructors as $instructor)
                        <label style="display: flex; align-items: center; gap: 0.75rem; padding: 0.85rem 1rem; border-bottom: 1px solid #f3f4f6; cursor: pointer; {{ $loop->last ? 'border-bottom: none;' : '' }}">
                            <input type="checkbox" name="instructor_ids[]" value="{{ $instructor->id }}"
                                   {{ in_array($instructor->id, old('instructor_ids', $assignedIds)) ? 'checked' : '' }}
                                   style="accent-color: #db570a; width: 1.1rem; height: 1.1rem;">

                            <div style="width: 2rem; height: 2rem; border-radius: 50%; background: linear-gradient(135deg, #0891b2, #06b6d4); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <span style="color: white; font-size: 0.75rem; font-weight: 700;">{{ substr($instructor->full_name, 0, 1) }}</span>
                            </div>

                            <div style="flex: 1;">
                                <p style="font-weight: 600; color: #1f2937; margin: 0; font-size: 0.875rem;">{{ $instructor->full_name }}</p>
                                <p style="color: #6b7280; font-size: 0.75rem; margin: 0;">{{ $instructor->email }}</p>
                            </div>

                            @if($instructor->position)
                                <span style="padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 600; background: #ecfeff; color: #0891b2;">
                                    {{ ucfirst($instructor->position) }}
                                </span>
                            @endif
                        </label>
                    @endforeach
                </div>

                <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e5e7eb;">
                    <button type="submit" style="flex: 1; padding: 0.8rem 1.5rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; cursor: pointer;">
                        <i class="ti ti-device-floppy"></i> Save Assignments
                    </button>
                    <a href="{{ route('institution.subjects.index') }}" style="padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center;">
                        Cancel
                    </a>
                </div>
            @else
                <div style="text-align: center; padding: 2rem;">
                    <i class="ti ti-users-off" style="font-size: 3rem; color: #d1d5db; display: block; margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #6b7280;">No instructors in this institution</h3>
                    <p style="color: #9ca3af; font-size: 0.875rem;">Add instructors first, then come back to assign them to subjects.</p>
                    <a href="{{ route('institution.members.create') }}" style="display: inline-block; margin-top: 1rem; padding: 0.6rem 1.25rem; background: #db570a; color: white; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; text-decoration: none;">
                        <i class="ti ti-plus"></i> Add Instructor
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

@endsection