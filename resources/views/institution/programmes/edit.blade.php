@extends('layouts.librarian')

@section('title', 'Edit Programme')
@section('page-title', 'Edit Programme')

@section('content')

<div class="max-w-2xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.programmes.index') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Programmes
        </a>
    </div>

    <div style="background: white; border-radius: 1rem; border: 1px solid #e5e7eb; overflow: hidden;">
        <div style="padding: 1rem 1.5rem; background: #faf8f5; border-bottom: 1px solid #e5e7eb;">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: #1a1a2e; margin: 0;">
                <i class="ti ti-edit"></i> Edit {{ $programme->name }}
            </h3>
        </div>

        <form method="POST" action="{{ route('institution.programmes.update', $programme) }}" style="padding: 1.5rem;">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Programme Name <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $programme->name) }}" required
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                    @error('name') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Code <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $programme->code) }}" required maxlength="20"
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem; font-family: monospace; text-transform: uppercase;">
                    @error('code') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Level</label>
                    <input type="text" name="level" value="{{ old('level', $programme->level) }}" maxlength="50"
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                    @error('level') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Duration (Years) <span style="color: #dc2626;">*</span></label>
                    <input type="number" name="duration_years" value="{{ old('duration_years', $programme->duration_years) }}" required min="1" max="10"
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                    @error('duration_years') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Description</label>
                    <textarea name="description" rows="3"
                              style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">{{ old('description', $programme->description) }}</textarea>
                    @error('description') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $programme->is_active) ? 'checked' : '' }} style="accent-color: #db570a; width: 1.1rem; height: 1.1rem;">
                        <span style="font-size: 0.85rem; font-weight: 600; color: #1a1a2e;">Active</span>
                    </label>
                    <p style="color: #6b7280; font-size: 0.7rem; margin-top: 0.25rem; margin-left: 1.6rem;">Inactive programmes are hidden from new subject creation and the upload form.</p>
                </div>

                <div style="display: flex; gap: 0.75rem; padding-top: 0.5rem; border-top: 1px solid #e5e7eb;">
                    <button type="submit" style="flex: 1; padding: 0.8rem 1.5rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; cursor: pointer;">
                        <i class="ti ti-device-floppy"></i> Save Changes
                    </button>
                    <a href="{{ route('institution.programmes.index') }}" style="padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center;">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection