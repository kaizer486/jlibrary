@extends('layouts.librarian')

@section('title', 'Upload ' . $roleLabel . 's')
@section('page-title', 'Upload ' . $roleLabel . 's')

@section('content')

<div class="max-w-2xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.enrollment.index') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <div style="background: white; border-radius: 1rem; border: 1px solid rgba(0,0,0,0.06); overflow: hidden;">

        <div style="padding: 1rem 1.5rem; background: rgba(91, 33, 182, 0.04); border-bottom: 1px solid rgba(91, 33, 182, 0.08);">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: #1a1a2e; margin: 0;">
                <i class="ti ti-upload"></i> Upload {{ $roleLabel }} CSV
            </h3>
        </div>

        <form method="POST" action="{{ route('institution.enrollment.preview', $role) }}" enctype="multipart/form-data" style="padding: 1.5rem;">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem;">CSV File</label>
                    <input type="file" name="csv" accept=".csv,.txt" required
                           style="width: 100%; padding: 0.6rem 0.75rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; font-size: 0.875rem;">
                    @error('csv')
                        <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                    <p style="color: #6b7280; font-size: 0.75rem; margin-top: 0.4rem;">
                        Columns: <code style="background: #f3f4f6; padding: 0.1rem 0.35rem; border-radius: 0.25rem;">full_name</code>, <code style="background: #f3f4f6; padding: 0.1rem 0.35rem; border-radius: 0.25rem;">email</code>.
                        <a href="{{ route('institution.enrollment.template', $role) }}" style="color: #db570a; text-decoration: underline;">Download template</a>
                    </p>
                </div>

                @if($role === 'instructor')
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem;">Position</label>
                        <select name="position" style="width: 100%; padding: 0.6rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; font-size: 0.875rem;">
                            <option value="teacher">Teacher</option>
                            <option value="lecturer">Lecturer</option>
                            <option value="professor">Professor</option>
                        </select>
                        <p style="color: #6b7280; font-size: 0.75rem; margin-top: 0.4rem;">Applies to every row in the CSV. Enroll separately if you need mixed positions.</p>
                    </div>
                @endif

                <div style="padding: 1rem; background: rgba(219, 87, 10, 0.04); border: 1px solid rgba(219, 87, 10, 0.1); border-radius: 0.75rem;">
                    <p style="color: #6b7280; font-size: 0.85rem; margin: 0;">
                        <i class="ti ti-info-circle" style="color: #db570a;"></i>
                        You will see a preview before any accounts are created. No emails are sent until you confirm.
                    </p>
                </div>

                <button type="submit" style="padding: 0.8rem 2rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; cursor: pointer;">
                    <i class="ti ti-eye"></i> Preview Rows
                </button>
            </div>
        </form>
    </div>
</div>

@endsection