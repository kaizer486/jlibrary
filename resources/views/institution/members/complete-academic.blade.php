@extends('layouts.librarian')

@section('title', 'Complete Academic Info')
@section('page-title', 'Complete Academic Info')

@section('content')

<div class="max-w-7xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.members.index') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Members
        </a>
    </div>

    <div class="mb-6">
        <h1 style="font-size: 1.25rem; font-weight: 700; color: #1a1a2e; margin: 0;">
            <i class="ti ti-school"></i> Complete Academic Info
        </h1>
        <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
            Fill in missing programme / year / semester (or class / level) for already-enrolled students. No need to re-enroll them.
        </p>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem; color: #065f46;">
            <i class="ti ti-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fca5a5; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem; color: #991b1b;">
            <strong>Please fix:</strong>
            <ul style="margin: 0.5rem 0 0 1rem;">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem;">
        <form method="GET" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
            <select name="filter" style="padding: 0.6rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                <option value="missing" {{ request('filter', 'missing') === 'missing' ? 'selected' : '' }}>Missing info only</option>
                <option value="all" {{ request('filter') === 'all' ? 'selected' : '' }}>All students</option>
            </select>
            <button type="submit" style="padding: 0.6rem 1.25rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; cursor: pointer;">
                <i class="ti ti-filter"></i> Apply
            </button>
        </form>
    </div>

    @if($students->count() > 0)
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; overflow: hidden;">
            <div class="overflow-x-auto">
                <table style="width: 100%; font-size: 0.875rem; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #faf8f5; text-align: left; border-bottom: 1px solid #e5e7eb;">
                            <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Student</th>
                            <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Email</th>
                            <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Academic Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            @php
                                $missing = $institution->usesProgrammeHierarchy()
                                    ? (!$student->programme_id || !$student->year_of_study || !$student->current_semester)
                                    : !$student->class_level;
                            @endphp
                            <tr style="border-bottom: 1px solid #f3f4f6;">
                                <td style="padding: 0.75rem 1rem;">
                                    <div style="font-weight: 600; color: #1a1a2e;">{{ $student->full_name }}</div>
                                    @if($student->reg_number)
                                        <div style="font-size: 0.7rem; color: #6b7280; font-family: monospace;">{{ $student->reg_number }}</div>
                                    @endif
                                </td>
                                <td style="padding: 0.75rem 1rem; color: #4b5563; font-size: 0.8rem;">{{ $student->email }}</td>
                                <td style="padding: 0.75rem 1rem;">
                                    <form method="POST" action="{{ route('institution.members.save-academic', $student->id) }}" style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                                        @csrf
                                        @if($institution->usesProgrammeHierarchy())
                                            <select name="programme_id" required style="padding: 0.45rem 0.7rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.4rem; font-size: 0.8rem;">
                                                <option value="">Programme</option>
                                                @foreach($programmes as $p)
                                                    <option value="{{ $p->id }}" {{ $student->programme_id == $p->id ? 'selected' : '' }}>{{ $p->code }}</option>
                                                @endforeach
                                            </select>
                                            <select name="year_of_study" required style="padding: 0.45rem 0.7rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.4rem; font-size: 0.8rem;">
                                                <option value="">Year</option>
                                                @for($i=1; $i<=10; $i++)
                                                    <option value="{{ $i }}" {{ $student->year_of_study == $i ? 'selected' : '' }}>Year {{ $i }}</option>
                                                @endfor
                                            </select>
                                            <select name="current_semester" required style="padding: 0.45rem 0.7rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.4rem; font-size: 0.8rem;">
                                                <option value="">Sem</option>
                                                <option value="I" {{ $student->current_semester === 'I' ? 'selected' : '' }}>I</option>
                                                <option value="II" {{ $student->current_semester === 'II' ? 'selected' : '' }}>II</option>
                                            </select>
                                        @else
                                            <input type="text" name="class_level" required value="{{ $student->class_level }}" placeholder="e.g. Form 1" style="padding: 0.45rem 0.7rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.4rem; font-size: 0.8rem; width: 110px;">
                                        @endif
                                        <button type="submit" style="padding: 0.45rem 0.85rem; background: {{ $missing ? '#db570a' : '#10b981' }}; color: white; border: none; border-radius: 0.4rem; font-weight: 600; font-size: 0.75rem; cursor: pointer;">
                                            <i class="ti ti-device-floppy"></i> Save
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div style="margin-top: 1.5rem;">{{ $students->appends(request()->query())->links() }}</div>
    @else
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 3rem; text-align: center;">
            <i class="ti ti-check-circle" style="font-size: 3rem; color: #10b981; display: block; margin-bottom: 1rem;"></i>
            <h3 style="font-size: 1.1rem; font-weight: 600; color: #065f46;">All students have complete academic info</h3>
            <p style="color: #9ca3af; font-size: 0.875rem;">Nothing to fill in right now.</p>
        </div>
    @endif
</div>

@endsection