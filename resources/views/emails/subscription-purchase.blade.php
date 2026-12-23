@extends('emails.layouts.email')

@section('content')
<div class="text-center mb-6">
    <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-emerald-100 rounded-2xl flex items-center justify-center mx-auto">
        <i class="ti ti-circle-check text-4xl text-green-600"></i>
    </div>
</div>

<h1 class="text-2xl font-bold text-gray-800 mb-2 text-center">Subscription Activated!</h1>
<p class="text-gray-500 text-center mb-6">
    Hello {{ $userName }}, your subscription is now active.
</p>

<div class="bg-purple-50 border border-purple-200 rounded-xl p-5 mb-6 text-center">
    <p class="text-xs text-purple-600 uppercase tracking-wider font-semibold">Subscription Period</p>
    <p class="text-lg font-bold text-purple-800 mt-1">
        {{ $subscription->starts_at?->format('M j, Y') }} — {{ $subscription->ends_at?->format('M j, Y') }}
    </p>
    <p class="text-xs text-purple-500 mt-1">
        All books below will lock automatically on {{ $subscription->ends_at?->format('M j, Y') }}.
    </p>
</div>

{{-- Book table --}}
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-6">
    <table class="w-full text-sm" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="text-align:left; padding: 10px 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280;">Book Title</th>
                <th style="text-align:left; padding: 10px 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280;">Reading Link</th>
                <th style="text-align:left; padding: 10px 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280;">PIN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr style="border-top: 1px solid #e5e7eb;">
                    <td style="padding: 12px 14px; font-weight: 600; color: #1f2937;">{{ $row['title'] }}</td>
                    <td style="padding: 12px 14px;">
                        <a href="{{ $row['url'] }}" style="color: #7c3aed; text-decoration: none; font-weight: 600;">
                            Read Online →
                        </a>
                    </td>
                    <td style="padding: 12px 14px; font-family: monospace; font-weight: 700; color: #b45309; letter-spacing: 0.15em; font-size: 16px;">
                        {{ $row['pin'] }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-6">
    <h3 class="font-semibold text-amber-800 mb-2 flex items-center gap-2">
        <i class="ti ti-lock text-amber-600"></i> How to read
    </h3>
    <ol class="text-sm text-amber-700 list-decimal pl-5 space-y-1">
        <li>Click the reading link for any book.</li>
        <li>Sign in to your JLIBRARY account if prompted.</li>
        <li>Enter that book's 4-digit PIN the first time you open it.</li>
        <li>Your device is trusted for that book; PIN is not needed again unless you switch devices.</li>
    </ol>
    <p class="text-xs text-amber-600 mt-3">
        Each PIN is unique to you and that book. Access is restricted to your account. When the subscription expires, all books lock automatically.
    </p>
</div>

<div class="text-center">
    <a href="{{ route('user.subscription.index') }}"
       class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-3 rounded-xl font-semibold text-center hover:shadow-lg transition inline-flex items-center justify-center gap-2">
        <i class="ti ti-book"></i> Manage Subscription
    </a>
</div>

<p class="text-center text-xs text-gray-400 mt-6">
    Need help? Contact us at <a href="mailto:info@jlibrary.co.tz" class="text-purple-500">info@jlibrary.co.tz</a>
</p>
@endsection