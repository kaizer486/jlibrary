@extends('layouts.librarian')

@section('title', 'Payment Status')

@section('content')

<div class="max-w-2xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="status-card" style="background: rgba(255,255,255,0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(30, 58, 95, 0.1); border-radius: 1rem; padding: 2rem; text-align: center; box-shadow: 0 8px 32px rgba(0,0,0,0.06);">

        @if($subscription->payment_status === 'paid')
            <!-- Success -->
            <div style="width: 5rem; height: 5rem; border-radius: 9999px; background: rgba(6, 95, 70, 0.08); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="ti ti-check" style="font-size: 2.5rem; color: #065f46;"></i>
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a1a2e; margin-bottom: 0.5rem;">Payment Successful</h2>
            <p style="color: #6b7280; margin-bottom: 0.5rem;">Your {{ ucfirst($subscription->plan) }} plan is now active.</p>
            @if($subscription->ends_at)
                <p style="color: #9ca3af; font-size: 0.875rem; margin-bottom: 1.5rem;">Valid until {{ $subscription->ends_at->format('M d, Y') }}</p>
            @endif
            <a href="{{ route('institution.subscription.index') }}" class="status-btn-primary">
                <i class="ti ti-arrow-left"></i> Back to Subscription
            </a>

        @elseif($subscription->payment_status === 'pending')
            <!-- Pending -->
            <div style="width: 5rem; height: 5rem; border-radius: 9999px; background: rgba(217, 119, 6, 0.08); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="ti ti-loader" style="font-size: 2.5rem; color: #d97706; animation: spin 1.5s linear infinite;"></i>
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a1a2e; margin-bottom: 0.5rem;">Waiting for Payment Confirmation</h2>
            <p style="color: #6b7280; margin-bottom: 1rem;">
                If you have completed the payment on PesaPal, this page updates automatically. If you closed the PesaPal page before paying, start again below.
            </p>

            <div style="background: rgba(30, 58, 95, 0.03); border: 1px solid rgba(30, 58, 95, 0.06); border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem; text-align: left;">
                <div style="display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
                    <div>
                        <p style="font-size: 0.75rem; color: #6b7280; margin: 0;">Plan</p>
                        <p style="color: #1a1a2e; font-weight: 600; margin: 0; text-transform: capitalize;">{{ $subscription->plan }}</p>
                    </div>
                    <div>
                        <p style="font-size: 0.75rem; color: #6b7280; margin: 0;">Amount</p>
                        <p style="color: #db570a; font-weight: 700; margin: 0;">TSh {{ number_format($subscription->amount ?? 0, 2) }}</p>
                    </div>
                    @if($payment)
                        <div>
                            <p style="font-size: 0.75rem; color: #6b7280; margin: 0;">Reference</p>
                            <p style="color: #1a1a2e; font-family: monospace; font-size: 0.875rem; margin: 0;">{{ $payment->invoice_number }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="status-actions" style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('institution.subscription.payment-status', $subscription->id) }}" class="status-btn-secondary">
                    <i class="ti ti-refresh"></i> Check Status
                </a>
                <a href="{{ route('institution.subscription.index') }}" class="status-btn-primary">
                    <i class="ti ti-arrow-left"></i> Back to Plans
                </a>
            </div>
            <p style="font-size: 0.7rem; color: #9ca3af; margin-top: 1rem;">Checking automatically every few seconds...</p>

        @else
            <!-- Failed -->
            <div style="width: 5rem; height: 5rem; border-radius: 9999px; background: rgba(220, 38, 38, 0.08); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="ti ti-x" style="font-size: 2.5rem; color: #dc2626;"></i>
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a1a2e; margin-bottom: 0.5rem;">Payment Failed</h2>
            <p style="color: #6b7280; margin-bottom: 1.5rem;">{{ $subscription->mpesa_response_description ?? 'Payment could not be completed.' }}</p>
            <a href="{{ route('institution.subscription.index') }}" class="status-btn-primary">
                <i class="ti ti-refresh"></i> Try Again
            </a>
        @endif
    </div>
</div>

@if($subscription->payment_status === 'pending')
<style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<script>
    (function () {
        var attempts = 0;
        var maxAttempts = 60; // about 5 minutes at 5 s
        var url = @json(route('institution.subscription.payment-check', $subscription->id));

        function tick() {
            attempts++;
            if (attempts > maxAttempts) return;

            fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
                .then(function (response) { return response.ok ? response.json() : null; })
                .then(function (data) {
                    if (data && data.is_final) {
                        window.location.reload();
                        return;
                    }
                    setTimeout(tick, 5000);
                })
                .catch(function () { setTimeout(tick, 5000); });
        }

        setTimeout(tick, 5000);
    })();
</script>
@endif

<style>
    .status-btn-primary,
    .status-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
    }

    .status-btn-primary {
        background: #db570a;
        color: white;
        font-weight: 600;
        border: none;
    }

    .status-btn-primary:hover {
        background: #c44a08;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(219, 87, 10, 0.3);
    }

    .status-btn-secondary {
        background: rgba(255,255,255,0.7);
        color: #475569;
        font-weight: 500;
        border: 1px solid rgba(30, 58, 95, 0.12);
    }

    .status-btn-secondary:hover {
        border-color: #1e3a5f;
        background: rgba(255,255,255,0.9);
        color: #1a1a2e;
    }

    @media (max-width: 640px) {
        .status-actions { flex-direction: column; align-items: stretch; }
        .status-actions a { justify-content: center; }
    }
</style>

@endsection
