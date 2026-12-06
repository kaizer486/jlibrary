@extends('layouts.librarian')

@section('title', 'Bulk Enrollment')
@section('page-title', 'Bulk Enrollment')

@section('content')

<div class="max-w-5xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #1a1a2e; margin: 0;">Enroll Members to {{ $institution->name }}</h2>
        <p style="color: #6b7280; font-size: 0.875rem; margin-top: 0.25rem;">Upload a CSV to create multiple accounts at once. Each row creates an account, links it to this institution, and emails a temporary password.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <a href="{{ route('institution.enrollment.create', 'instructor') }}" style="display: block; background: white; border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 1rem; padding: 1.5rem; text-decoration: none; transition: all 0.2s;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.75rem; background: rgba(91, 33, 182, 0.1); display: flex; align-items: center; justify-content: center;">
                    <i class="ti ti-school" style="color: #5b21b6; font-size: 1.25rem;"></i>
                </div>
                <h3 style="font-size: 1rem; font-weight: 600; color: #1a1a2e; margin: 0;">Enroll Instructors</h3>
            </div>
            <p style="color: #6b7280; font-size: 0.85rem; margin: 0;">Teachers, lecturers, and professors. They can upload notes once the notes module is enabled.</p>
        </a>

        <a href="{{ route('institution.enrollment.create', 'user') }}" style="display: block; background: white; border: 1px solid rgba(219, 87, 10, 0.12); border-radius: 1rem; padding: 1.5rem; text-decoration: none; transition: all 0.2s;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.75rem; background: rgba(219, 87, 10, 0.1); display: flex; align-items: center; justify-content: center;">
                    <i class="ti ti-users" style="color: #db570a; font-size: 1.25rem;"></i>
                </div>
                <h3 style="font-size: 1rem; font-weight: 600; color: #1a1a2e; margin: 0;">Enroll Students</h3>
            </div>
            <p style="color: #6b7280; font-size: 0.85rem; margin: 0;">Regular members. They can read, borrow, and (once enabled) download notes.</p>
        </a>
    </div>

    @if($recentBatches->count() > 0)
        <div style="background: white; border: 1px solid rgba(0,0,0,0.06); border-radius: 1rem; overflow: hidden;">
            <div style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb; background: rgba(91, 33, 182, 0.03);">
                <h3 style="font-size: 0.95rem; font-weight: 600; color: #1a1a2e; margin: 0;">Recent Batches</h3>
            </div>
            <table style="width: 100%; font-size: 0.85rem; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; background: #faf8f5; border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 0.65rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Date</th>
                        <th style="padding: 0.65rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Role</th>
                        <th style="padding: 0.65rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">By</th>
                        <th style="padding: 0.65rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase; text-align: center;">Created</th>
                        <th style="padding: 0.65rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase; text-align: center;">Skipped</th>
                        <th style="padding: 0.65rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase; text-align: center;">Failed</th>
                        <th style="padding: 0.65rem 1rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBatches as $batch)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.65rem 1rem; color: #374151;">{{ $batch->created_at->format('M d, Y H:i') }}</td>
                            <td style="padding: 0.65rem 1rem;">
                                <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 500; background: {{ $batch->role === 'instructor' ? 'rgba(91, 33, 182, 0.08)' : 'rgba(219, 87, 10, 0.08)' }}; color: {{ $batch->role === 'instructor' ? '#5b21b6' : '#db570a' }};">
                                    {{ $batch->role === 'instructor' ? 'Instructors' : 'Students' }}
                                </span>
                            </td>
                            <td style="padding: 0.65rem 1rem; color: #6b7280;">{{ $batch->uploader->full_name ?? '—' }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: center; color: #065f46; font-weight: 600;">{{ $batch->created_count }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: center; color: #d97706; font-weight: 600;">{{ $batch->skipped_count }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: center; color: #dc2626; font-weight: 600;">{{ $batch->failed_count }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: right;">
                                <a href="{{ route('institution.enrollment.result', $batch->id) }}" style="color: #5b21b6; text-decoration: none; font-size: 0.85rem;">View →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<style>
    a[href*="enrollment/create"]:hover {
        border-color: #db570a !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
</style>

@endsection