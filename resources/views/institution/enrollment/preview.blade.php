@extends('layouts.librarian')

@section('title', 'Preview Enrollment')
@section('page-title', 'Preview Enrollment')

@section('content')

<div class="max-w-4xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.enrollment.create', $role) }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to upload
        </a>
    </div>

    <div style="background: white; border-radius: 1rem; border: 1px solid rgba(0,0,0,0.06); overflow: hidden;">

        <div style="padding: 1rem 1.5rem; background: rgba(91, 33, 182, 0.04); border-bottom: 1px solid rgba(91, 33, 182, 0.08);">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: #1a1a2e; margin: 0;">
                <i class="ti ti-eye"></i> Preview: {{ count($rows) }} {{ Str::plural('row', count($rows)) }}
            </h3>
            <p style="color: #6b7280; font-size: 0.8rem; margin: 0.25rem 0 0 0;">Nothing has been created yet. Review below, then confirm.</p>
        </div>

        <div style="max-height: 28rem; overflow-y: auto;">
            <table style="width: 100%; font-size: 0.85rem; border-collapse: collapse;">
                <thead style="position: sticky; top: 0; background: #faf8f5;">
                    <tr style="text-align: left;">
                        <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">#</th>
                        <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Full Name</th>
                                               <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Email</th>
                                               @if($role === 'user')
                            <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Reg Number</th>
                            <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Programme</th>
                            <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Year</th>
                            <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Sem</th>
                        @endif
                        <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">{{ $role === 'instructor' ? 'Position' : 'Class / Level' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $i => $row)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.6rem 1rem; color: #9ca3af;">{{ $i + 1 }}</td>
                            <td style="padding: 0.6rem 1rem; color: #1f2937;">{{ $row['full_name'] ?: '—' }}</td>
                                                     <td style="padding: 0.6rem 1rem; color: #1f2937; font-family: monospace;">{{ $row['email'] ?? '—' }}</td>
                                                      @if($role === 'user')
                                <td style="padding: 0.6rem 1rem; color: #4b5563; font-family: monospace;">{{ $row['reg_number'] ?? '—' }}</td>
                                <td style="padding: 0.6rem 1rem; color: #4b5563; font-family: monospace;">{{ $row['programme_code'] ?? '—' }}</td>
                                <td style="padding: 0.6rem 1rem; color: #4b5563;">{{ $row['year_of_study'] ?? '—' }}</td>
                                <td style="padding: 0.6rem 1rem; color: #4b5563;">{{ $row['current_semester'] ?? '—' }}</td>
                            @endif
                            <td style="padding: 0.6rem 1rem; color: #4b5563;">{{ $row['class_level'] ?? $row['position'] ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="padding: 1.25rem 1.5rem; border-top: 1px solid #e5e7eb; display: flex; gap: 0.75rem;">
            <form method="POST" action="{{ route('institution.enrollment.commit', $role) }}" style="flex: 1;">
                @csrf
                <button type="submit" style="width: 100%; padding: 0.8rem 1.5rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; cursor: pointer;">
                    <i class="ti ti-check"></i> Confirm & Create {{ count($rows) }} Accounts
                </button>
            </form>
            <a href="{{ route('institution.enrollment.create', $role) }}" style="padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center;">
                Cancel
            </a>
        </div>
    </div>
</div>

@endsection