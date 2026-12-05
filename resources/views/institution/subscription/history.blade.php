@extends('layouts.librarian')

@section('title', 'Subscription History')

@section('content')

<div class="max-w-6xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.subscription.index') }}" class="back-link">
            <i class="ti ti-arrow-left"></i> Back to Subscription
        </a>
    </div>

    <div class="history-card">

        <div class="history-header">
            <h2 style="font-size: 1.125rem; font-weight: 700; color: #1a1a2e; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                <i class="ti ti-history" style="color: #1e3a5f;"></i> Full Subscription History
            </h2>
        </div>

        <div style="padding: 1.5rem;">
            @if($history->count() > 0)
                <div style="overflow-x: auto;">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Plan</th>
                                <th>Period</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $entry)
                                @php
                                    $paidPayment = $entry->payments->firstWhere('status', 'paid');
                                    $badge = match($entry->status) {
                                        'active'    => 'color: #065f46; background: rgba(6, 95, 70, 0.08);',
                                        'expired'   => 'color: #dc2626; background: rgba(220, 38, 38, 0.08);',
                                        'pending'   => 'color: #d97706; background: rgba(217, 119, 6, 0.08);',
                                        default     => 'color: #6b7280; background: rgba(0, 0, 0, 0.04);',
                                    };
                                    $methodLabel = match($entry->payment_method) {
                                        'pesapal' => 'PesaPal',
                                        'admin'   => 'Admin',
                                        null      => 'N/A',
                                        default   => ucfirst($entry->payment_method),
                                    };
                                @endphp
                                <tr>
                                    <td style="color: #6b7280;">{{ $history->firstItem() + $loop->index }}</td>
                                    <td style="font-weight: 600; color: #1a1a2e;">{{ $entry->plan ? ucfirst($entry->plan) : 'N/A' }}</td>
                                    <td style="color: #4b5563;">{{ $entry->billing_period ? ucwords(str_replace('_', ' ', $entry->billing_period)) : 'N/A' }}</td>
                                    <td style="color: #4b5563;">{{ $entry->starts_at ? $entry->starts_at->format('M d, Y') : 'N/A' }}</td>
                                    <td style="color: #4b5563;">{{ $entry->ends_at ? $entry->ends_at->format('M d, Y') : 'N/A' }}</td>
                                    <td style="font-weight: 600; color: #db570a;">TSh {{ number_format($entry->amount ?? 0, 2) }}</td>
                                    <td style="color: #4b5563;">{{ $methodLabel }}</td>
                                    <td>
                                        <span style="display: inline-block; padding: 0.15rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 500; {{ $badge }}">
                                            {{ ucfirst($entry->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($paidPayment)
                                            <a href="{{ route('invoices.subscription', $paidPayment->id) }}" style="color: #db570a; font-size: 0.8rem; text-decoration: none; font-weight: 500;">
                                                <i class="ti ti-file-invoice"></i> View
                                            </a>
                                        @else
                                            <span style="color: #9ca3af;">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 1.5rem;">
                    {{ $history->links() }}
                </div>
            @else
                <p style="color: #9ca3af; text-align: center; padding: 2rem 0;">No subscription history found.</p>
            @endif
        </div>
    </div>
</div>

<style>
    .back-link {
        color: #5b21b6;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        text-decoration: none;
        font-weight: 500;
    }
    .back-link:hover { color: #4c1d95; }

    .history-card {
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(30, 58, 95, 0.1);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0,0,0,0.06);
    }

    .history-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(30, 58, 95, 0.08);
        background: rgba(30, 58, 95, 0.03);
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .history-table thead {
        background: rgba(30, 58, 95, 0.03);
        border-bottom: 1px solid rgba(30, 58, 95, 0.08);
    }

    .history-table th {
        padding: 0.75rem 1rem;
        text-align: left;
        font-size: 0.65rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .history-table td {
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        border-bottom: 1px solid rgba(30, 58, 95, 0.04);
    }

    .history-table tbody tr:hover { background: rgba(30, 58, 95, 0.03); }

    @media (max-width: 768px) {
        .history-table { font-size: 0.75rem; }
        .history-table td, .history-table th { padding: 0.5rem; }
    }
</style>

@endsection
