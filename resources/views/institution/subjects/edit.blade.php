@extends('layouts.librarian')

@section('title', 'Edit Subject')
@section('page-title', 'Edit Subject')

@section('content')

<div class="max-w-2xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.subjects.index') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Subjects
        </a>
    </div>

    <div style="background: white; border-radius: 1rem; border: 1px solid #e5e7eb; overflow: hidden;">
        <div style="padding: 1rem 1.5rem; background: #faf8f5; border-bottom: 1px solid #e5e7eb;">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: #1a1a2e; margin: 0;">
                <i class="ti ti-edit"></i> Edit {{ $subject->name }}
            </h3>
        </div>

        <form method="POST" action="{{ route('institution.subjects.update', $subject) }}" style="padding: 1.5rem;">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Subject Name <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $subject->name) }}" required
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                    @error('name') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Subject Code <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $subject->code) }}" required maxlength="20"
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem; font-family: monospace; text-transform: uppercase;">
                    @error('code') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                @if($institution->usesProgrammeHierarchy() && $programmes->count() > 0)
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Programme</label>
                        <select name="programme_id" style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                            <option value="">— None (General subject) —</option>
                            @foreach($programmes as $p)
                                <option value="{{ $p->id }}" {{ old('programme_id', $subject->programme_id) == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->code }})</option>
                            @endforeach
                        </select>
                        @error('programme_id') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Year of Study <span style="color: #dc2626;">*</span></label>
                        <select name="year_of_study" required style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('year_of_study', $subject->year_of_study) == $i ? 'selected' : '' }}>Year {{ $i }}</option>
                            @endfor
                        </select>
                        @error('year_of_study') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Semester <span style="color: #dc2626;">*</span></label>
                        <select name="semester" required style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                            <option value="I" {{ old('semester', $subject->semester) == 'I' ? 'selected' : '' }}>Semester I</option>
                            <option value="II" {{ old('semester', $subject->semester) == 'II' ? 'selected' : '' }}>Semester II</option>
                        </select>
                        @error('semester') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Credits</label>
                    <input type="number" name="credits" value="{{ old('credits', $subject->credits) }}" min="0" max="100"
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                    @error('credits') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Description</label>
                    <textarea name="description" rows="3"
                              style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">{{ old('description', $subject->description) }}</textarea>
                    @error('description') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $subject->is_active) ? 'checked' : '' }} style="accent-color: #db570a; width: 1.1rem; height: 1.1rem;">
                        <span style="font-size: 0.85rem; font-weight: 600; color: #1a1a2e;">Active</span>
                    </label>
                </div>

                <div style="display: flex; gap: 0.75rem; padding-top: 0.5rem; border-top: 1px solid #e5e7eb;">
                    <button type="submit" style="flex: 1; padding: 0.8rem 1.5rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; cursor: pointer;">
                        <i class="ti ti-device-floppy"></i> Save Changes
                    </button>
                    <a href="{{ route('institution.subjects.index') }}" style="padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center;">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection