@extends('layouts.librarian')

@section('title', 'Programmes')
@section('page-title', 'Programmes')

@section('content')

<div class="max-w-7xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #1a1a2e; margin: 0;">Academic Programmes</h2>
            <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">Manage degree programmes for {{ $institution->name }}</p>
        </div>
        <a href="{{ route('institution.programmes.create') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; background: #db570a; color: white; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; text-decoration: none;">
            <i class="ti ti-plus"></i> Add Programme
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

    @if($programmes->count() > 0)
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; overflow: hidden;">
            <table style="width: 100%; font-size: 0.875rem; border-collapse: collapse;">
                <thead>
                    <tr style="background: #faf8f5; text-align: left; border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Name</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Code</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Level</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Duration</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Subjects</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase;">Status</th>
                        <th style="padding: 0.75rem 1rem; font-size: 0.7rem; font-weight: 600; color: #6b7280; text-transform: uppercase; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($programmes as $programme)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.75rem 1rem; font-weight: 600; color: #1f2937;">{{ $programme->name }}</td>
                            <td style="padding: 0.75rem 1rem; font-family: monospace; color: #4b5563;">{{ $programme->code }}</td>
                            <td style="padding: 0.75rem 1rem; color: #4b5563;">{{ $programme->level ?? '—' }}</td>
                            <td style="padding: 0.75rem 1rem; color: #4b5563;">{{ $programme->duration_years }} {{ Str::plural('year', $programme->duration_years) }}</td>
                            <td style="padding: 0.75rem 1rem;">
                                <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: #ede9fe; color: #5b21b6;">{{ $programme->subjects_count }}</span>
                            </td>
                            <td style="padding: 0.75rem 1rem;">
                                @if($programme->is_active)
                                    <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: #d1fae5; color: #065f46;">Active</span>
                                @else
                                    <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: #f3f4f6; color: #6b7280;">Inactive</span>
                                @endif
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: right;">
                                <a href="{{ route('institution.programmes.edit', $programme) }}" style="color: #2563eb; margin-right: 0.5rem; text-decoration: none;" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('institution.programmes.destroy', $programme) }}" onsubmit="return confirm('Delete {{ addslashes($programme->name) }}?')" style="display: inline;">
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
        <div style="margin-top: 1.5rem;">{{ $programmes->links() }}</div>
    @else
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 3rem; text-align: center;">
            <i class="ti ti-school" style="font-size: 3rem; color: #d1d5db; display: block; margin-bottom: 1rem;"></i>
            <h3 style="font-size: 1.1rem; font-weight: 600; color: #6b7280;">No programmes yet</h3>
            <p style="color: #9ca3af; font-size: 0.875rem;">Create your first academic programme to get started.</p>
            <a href="{{ route('institution.programmes.create') }}" style="display: inline-block; margin-top: 1rem; padding: 0.6rem 1.25rem; background: #db570a; color: white; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; text-decoration: none;">
                <i class="ti ti-plus"></i> Add Programme
            </a>
        </div>
    @endif

</div>

@endsection