@extends('layouts.librarian')

@section('title', 'Enrollment Result')
@section('page-title', 'Enrollment Result')

@section('content')

<div class="max-w-4xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.enrollment.index') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Enrollment
        </a>
    </div>

    <div style="background: white; border-radius: 1rem; border: 1px solid rgba(0,0,0,0.06); overflow: hidden;">

             <div style="padding: 1rem 1.5rem; background: rgba(91, 33, 182, 0.04); border-bottom: 1px solid rgba(91, 33, 182, 0.08); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h3 style="font-size: 1.1rem; font-weight: 700; color: #1a1a2e; margin: 0;">
                    Batch #{{ $batch->id }} — {{ $batch->role === 'instructor' ? 'Instructors' : 'Students' }}
                </h3>
                <p style="color: #6b7280; font-size: 0.8rem; margin: 0.25rem 0 0 0;">
                    Uploaded {{ $batch->created_at->format('M d, Y H:i') }} by {{ $batch->uploader->full_name ?? 'Unknown' }}
                </p>
            </div>
            @if($batch->created_count > 0)
                <a href="{{ route('institution.enrollment.print', $batch->id) }}" target="_blank"
                   style="display: inline-flex; align-items: center; gap: 0.4rem; background: #10b981; color: white; padding: 0.55rem 1.25rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; font-size: 0.85rem;">
                    <i class="ti ti-printer"></i> Print Enrollment Slip
                </a>
            @endif
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid #e5e7eb;">
            <div style="padding: 1rem; text-align: center; border-right: 1px solid #e5e7eb;">
                <p style="font-size: 1.75rem; font-weight: 700; color: #065f46; margin: 0;">{{ $batch->created_count }}</p>
                <p style="font-size: 0.7rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0.25rem 0 0 0;">Created</p>
            </div>
            <div style="padding: 1rem; text-align: center; border-right: 1px solid #e5e7eb;">
                <p style="font-size: 1.75rem; font-weight: 700; color: #d97706; margin: 0;">{{ $batch->skipped_count }}</p>
                <p style="font-size: 0.7rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0.25rem 0 0 0;">Skipped</p>
            </div>
            <div style="padding: 1rem; text-align: center;">
                <p style="font-size: 1.75rem; font-weight: 700; color: #dc2626; margin: 0;">{{ $batch->failed_count }}</p>
                <p style="font-size: 0.7rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0.25rem 0 0 0;">Failed</p>
            </div>
        </div>

        <div style="max-height: 30rem; overflow-y: auto;">
            <table style="width: 100%; font-size: 0.85rem; border-collapse: collapse;">
                <thead style="position: sticky; top: 0; background: #faf8f5;">
                                     <tr style="text-align: left;">
                        <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Login / Email</th>
                        <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Status</th>
                        <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Password</th>
                        <th style="padding: 0.6rem 1rem; color: #6b7280; font-weight: 600; font-size: 0.7rem; text-transform: uppercase;">Reason</th>
                    </tr>
                </thead>
                <tbody>
                                  @foreach($batch->rows as $row)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 0.6rem 1rem; font-family: monospace; color: #1f2937;">
                                @if($row->status === 'created' && $row->user)
                                    {{ $row->user->loginIdentity() }}
                                @else
                                    {{ $row->email }}
                                @endif
                            </td>
                            <td style="padding: 0.6rem 1rem;">
                                @if($row->status === 'created')
                                    <span style="display: inline-block; padding: 0.15rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: rgba(6, 95, 70, 0.1); color: #065f46;">✅ Created</span>
                                @elseif($row->status === 'skipped')
                                    <span style="display: inline-block; padding: 0.15rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: rgba(217, 119, 6, 0.1); color: #d97706;">⚠️ Skipped</span>
                                @else
                                    <span style="display: inline-block; padding: 0.15rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; background: rgba(220, 38, 38, 0.1); color: #dc2626;">❌ Failed</span>
                                @endif
                            </td>
                            <td style="padding: 0.6rem 1rem; font-family: monospace; font-size: 0.8rem; color: #065f46; font-weight: 600;">
                                {{ $row->temp_password ?? '—' }}
                            </td>
                            <td style="padding: 0.6rem 1rem; color: #6b7280; font-size: 0.8rem;">{{ $row->reason ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection