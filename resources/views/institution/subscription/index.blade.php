@extends('layouts.librarian')

@section('title', 'Subscription Management')

@section('content')

<!-- LIGHT BISQUE BACKGROUND -->
<div style="position: fixed; inset: 0; background: #e9e8e6; z-index: -10;"></div>

<div style="position: relative; z-index: 10; min-height: 100vh; padding: 1.5rem 0;">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
                    <span class="bg-gradient-to-br from-orange-500 to-amber-500 p-2 rounded-xl shadow-lg shadow-orange-500/20">
                        <i class="ti ti-credit-card text-white text-xl"></i>
                    </span>
                    Subscription Management
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">Manage your institution subscription plan</p>
            </div>
            <a href="{{ route('institution.subscription.history') }}"
               class="bg-white/70 hover:bg-white/90 text-slate-700 px-5 py-2.5 rounded-xl transition flex items-center gap-2 text-sm font-medium border border-slate-200/50 backdrop-blur-sm">
                <i class="ti ti-history"></i> History
            </a>
        </div>

        <!-- Validation errors (the modal is hidden, so show them here) -->
        @if($errors->any())
            <div class="mb-5 bg-red-50 border-2 border-red-200/60 text-red-700 rounded-xl px-4 py-3 text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Payment in progress -->
        @if($pendingSubscription)
            <div class="mb-5 bg-amber-50/80 border-2 border-amber-200/60 rounded-xl px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-amber-700 flex items-center gap-2">
                    <i class="ti ti-loader"></i>
                    You have a PesaPal payment waiting for confirmation.
                </p>
                <a href="{{ route('institution.subscription.payment-status', $pendingSubscription->id) }}"
                   class="text-sm font-semibold text-amber-800 underline">Check payment status</a>
            </div>
        @endif

        <!-- Current Subscription Status -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border-2 border-orange-200/60 shadow-sm p-5 mb-5">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[200px]">
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Current Subscription</p>
                    <div class="flex items-center gap-3 mt-0.5">
                        <h2 class="text-xl font-bold text-slate-800">{{ $stats['plan_label'] }}</h2>
                        <span class="text-sm font-medium {{ $stats['status_color'] }}">{{ $stats['status_label'] }}</span>
                        @if($stats['is_active'])
                            <span class="text-sm text-slate-500">({{ $stats['days_left'] }} days left)</span>
                        @endif
                    </div>
                    @if($stats['expires_at'])
                        <p class="text-xs text-slate-400">
                            {{ $stats['is_active'] ? 'Expires' : 'Expired' }}: {{ $stats['expires_at']->format('M d, Y') }}
                        </p>
                    @endif
                </div>

                @if($stats['is_active'])
                    <div class="bg-emerald-50/80 border-2 border-emerald-200/60 rounded-lg px-4 py-2">
                        <p class="text-sm text-emerald-700 flex items-center gap-2">
                            <i class="ti ti-lock"></i> Plan locked until expiry
                        </p>
                    </div>
                    <form method="POST" action="{{ route('institution.subscription.cancel') }}"
                          onsubmit="return confirm('Cancel your subscription? You will lose access to paid features immediately.');">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium px-3 py-2">
                            Cancel subscription
                        </button>
                    </form>
                @else
                    <div class="bg-amber-50/80 border-2 border-amber-200/60 rounded-lg px-4 py-2">
                        <p class="text-sm text-amber-700 flex items-center gap-2">
                            <i class="ti ti-alert-triangle"></i> No active plan
                        </p>
                    </div>
                @endif
            </div>

            @if($stats['is_active'])
                <div class="mt-4">
                    <div class="flex justify-between text-sm text-slate-500 mb-1">
                        <span>Subscription Progress</span>
                        <span>{{ $stats['progress'] }}%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-orange-500 to-amber-500 rounded-full transition-all duration-500" style="width: {{ $stats['progress'] }}%;"></div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Plans Title -->
        <div class="mb-4">
            <h3 class="text-base font-semibold text-slate-700">
                @if($stats['is_active'])
                    <span class="text-amber-600">Plan locked until subscription expires</span>
                @else
                    Choose Your Plan
                @endif
            </h3>
        </div>

        @if($plans->isEmpty())
            <div class="bg-white/80 border-2 border-slate-200/60 rounded-xl p-8 text-center text-slate-500 text-sm">
                No subscription plans are available right now. Please contact support.
            </div>
        @endif

        <!-- Plan Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($plans as $plan)
                @php
                    $isCurrentPlan = $stats['plan'] === $plan->slug && $stats['is_active'];
                    $isLocked      = $stats['is_active'] && !$isCurrentPlan;
                    $isExpiredPlan = $stats['is_expired'] && $stats['plan'] === $plan->slug;

                    $colors = [
                        'basic'      => ['border' => 'border-orange-200/80', 'bg' => 'bg-orange-50/80', 'btn' => 'from-orange-600 to-orange-500', 'shadow' => 'shadow-orange-500/20', 'text' => 'text-orange-600', 'light' => 'border-orange-100/60'],
                        'premium'    => ['border' => 'border-amber-200/80',  'bg' => 'bg-amber-50/80',  'btn' => 'from-amber-600 to-amber-500',   'shadow' => 'shadow-amber-500/20',  'text' => 'text-amber-600',  'light' => 'border-amber-100/60'],
                        'enterprise' => ['border' => 'border-orange-300/80', 'bg' => 'bg-orange-50/80', 'btn' => 'from-orange-600 to-amber-600',  'shadow' => 'shadow-orange-500/20', 'text' => 'text-orange-600', 'light' => 'border-orange-100/60'],
                    ];
                    $c = $colors[$plan->slug] ?? $colors['basic'];

                    $features = $plan->featureList();
                    $annualDiscount = $plan->discountPercent('annual');
                @endphp

                <div class="group bg-white/80 backdrop-blur-sm rounded-xl border-2 {{ $c['border'] }} hover:border-orange-300/70 transition-all duration-300 hover:shadow-xl hover:shadow-orange-500/10 overflow-hidden flex flex-col {{ $isCurrentPlan ? 'ring-2 ring-emerald-500' : '' }} {{ $isLocked ? 'opacity-60' : '' }}">

                    <div class="px-5 py-3 border-b-2 border-slate-200/60 {{ $c['bg'] }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-lg font-bold text-slate-800">{{ $plan->name }}</h4>
                                <p class="text-xs text-slate-500">{{ $plan->description }}</p>
                            </div>
                            @if($isCurrentPlan)
                                <span class="text-[10px] font-bold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full border border-emerald-200/60">Active</span>
                            @elseif($isExpiredPlan)
                                <span class="text-[10px] font-bold bg-red-100 text-red-700 px-2.5 py-1 rounded-full border border-red-200/60">Expired</span>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-4 flex-1 flex flex-col">
                        <div class="text-center pb-3 border-b-2 border-slate-200/60">
                            <span class="text-2xl font-bold {{ $c['text'] }}">TSh {{ number_format($plan->getPriceForPeriod('monthly')) }}</span>
                            <span class="text-sm text-slate-500">/ month</span>
                            @if($annualDiscount > 0)
                                <p class="text-xs text-emerald-600 mt-1">Save {{ $annualDiscount }}% with annual billing</p>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 mt-3">
                            <div class="bg-white/60 rounded-lg p-2.5 text-center border-2 {{ $c['light'] }}">
                                <div class="text-xs text-slate-500 font-medium">👥 Members</div>
                                <div class="text-base font-bold text-slate-700">
                                    {{ $plan->max_users ? 'Up to ' . number_format($plan->max_users) : '♾️ Unlimited' }}
                                </div>
                            </div>
                            <div class="bg-white/60 rounded-lg p-2.5 text-center border-2 {{ $c['light'] }}">
                                <div class="text-xs text-slate-500 font-medium">📚 Books</div>
                                <div class="text-base font-bold text-slate-700">
                                    {{ $plan->max_books ? 'Up to ' . number_format($plan->max_books) : '♾️ Unlimited' }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 flex-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Features</p>
                            <ul class="grid grid-cols-1 gap-1 mt-1.5">
                                @forelse(array_slice($features, 0, 5) as $feature)
                                    <li class="text-sm text-slate-600 flex items-center gap-2">
                                        <span class="text-emerald-500 text-sm">✓</span>
                                        {{ $feature }}
                                    </li>
                                @empty
                                    <li class="text-sm text-slate-400">Standard features included</li>
                                @endforelse
                                @if(count($features) > 5)
                                    <li class="text-xs text-slate-400">+{{ count($features) - 5 }} more features</li>
                                @endif
                            </ul>
                        </div>

                        <div class="mt-4 pt-3 border-t-2 border-slate-200/60">
                            @if($isCurrentPlan)
                                <button type="button" class="w-full py-2.5 bg-slate-100 border-2 border-slate-200/60 rounded-lg text-sm font-semibold text-slate-500 cursor-default">
                                    ✅ Current Plan
                                </button>
                            @elseif($isLocked)
                                <button type="button" class="w-full py-2.5 bg-slate-50 border-2 border-slate-200/60 rounded-lg text-sm font-semibold text-slate-400 cursor-not-allowed" disabled>
                                    🔒 Locked
                                </button>
                            @else
                                <button type="button" onclick="openPaymentModal('{{ $plan->slug }}')"
                                        class="w-full py-2.5 bg-gradient-to-r {{ $c['btn'] }} hover:shadow-lg {{ $c['shadow'] }} text-white rounded-lg text-sm font-semibold transition-all duration-300 hover:-translate-y-0.5">
                                    {{ $isExpiredPlan ? '🔄 Renew Now' : '💳 Subscribe' }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Recent History -->
        @if($history->count() > 0)
            <div class="mt-6 bg-white/80 backdrop-blur-sm rounded-xl border-2 border-slate-200/60 shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b-2 border-slate-200/60 flex justify-between items-center">
                    <h4 class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                        <i class="ti ti-history text-orange-500"></i> Recent Transactions
                    </h4>
                    <a href="{{ route('institution.subscription.history') }}" class="text-sm text-orange-600 hover:text-orange-700 font-medium">
                        View All →
                    </a>
                </div>
                <div class="divide-y divide-slate-200/60">
                    @foreach($history->take(4) as $item)
                        <div class="px-5 py-2.5 flex items-center justify-between hover:bg-orange-50/30 transition">
                            <div>
                                <p class="text-sm font-medium text-slate-700">{{ ucfirst($item->plan) }} Plan</p>
                                <p class="text-xs text-slate-400">{{ $item->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-slate-700">TSh {{ number_format($item->amount, 2) }}</p>
                                <span class="text-[10px] font-medium px-2.5 py-0.5 rounded-full border-2
                                    @if($item->status === 'active') bg-emerald-50 text-emerald-700 border-emerald-200/60
                                    @elseif($item->status === 'cancelled') bg-red-50 text-red-700 border-red-200/60
                                    @elseif($item->status === 'pending') bg-amber-50 text-amber-700 border-amber-200/60
                                    @else bg-slate-50 text-slate-500 border-slate-200/60 @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Payment Modal (PesaPal only) -->
<div id="paymentModal" class="fixed inset-0 bg-black/20 backdrop-blur-sm flex items-center justify-center z-50 hidden">
    <div class="bg-white/95 backdrop-blur-md border-2 border-white/60 rounded-2xl max-w-md w-full mx-4 overflow-hidden shadow-2xl">

        <div class="px-5 py-3.5 border-b-2 border-slate-200/50 bg-gradient-to-r from-orange-50 to-amber-50">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <span class="bg-gradient-to-br from-orange-500 to-amber-500 p-1.5 rounded-lg shadow-lg shadow-orange-500/20">
                        <i class="ti ti-credit-card text-white text-sm"></i>
                    </span>
                    Subscribe to <span id="modalPlanName" class="text-orange-600"></span>
                </h3>
                <button type="button" onclick="closePaymentModal()" class="text-slate-400 hover:text-slate-600 transition">
                    <i class="ti ti-x text-xl"></i>
                </button>
            </div>
        </div>

        <div class="p-5">
            <form method="POST" action="{{ route('institution.subscription.initiate-payment') }}" id="paymentForm">
                @csrf
                <input type="hidden" name="plan" id="modalPlan" value="">

                <div class="space-y-3.5">
                    <div>
                        <label for="billingPeriod" class="block text-sm font-semibold text-slate-700 mb-1">Billing Period</label>
                        <select name="period" id="billingPeriod" onchange="updateSummary()"
                                class="w-full px-4 py-2.5 bg-white/80 border-2 border-slate-200/60 rounded-lg text-sm text-slate-800 focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200 transition" required></select>
                    </div>

                    <div class="bg-orange-50/80 border-2 border-orange-200/60 rounded-lg p-3 flex items-center justify-between">
                        <span class="text-sm text-slate-600">Total to pay</span>
                        <span id="modalTotal" class="text-lg font-bold text-orange-600">TSh 0</span>
                    </div>

                    <div class="bg-amber-50/80 border-2 border-amber-200/60 rounded-lg p-3">
                        <p class="text-xs text-amber-700 flex items-start gap-2">
                            <i class="ti ti-info-circle mt-0.5"></i>
                            <span>You will be redirected to PesaPal to pay securely with mobile money (M-Pesa, Tigo Pesa, Airtel Money, HaloPesa) or card. Your plan activates automatically once payment is confirmed. Subscriptions do not renew automatically.</span>
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="terms" id="termsCheck" value="1" required class="w-4 h-4 accent-orange-600 cursor-pointer">
                        <label for="termsCheck" class="text-sm text-slate-600 cursor-pointer">I agree to the terms and conditions</label>
                    </div>

                    <button type="submit" id="payButton"
                            class="w-full py-3 bg-gradient-to-r from-orange-600 to-amber-600 hover:shadow-lg hover:shadow-orange-500/20 text-white rounded-lg text-sm font-semibold transition-all duration-300 hover:-translate-y-0.5 disabled:opacity-60 disabled:cursor-not-allowed">
                        <i class="ti ti-lock"></i> Pay with PesaPal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const SUBSCRIPTION_ACTIVE = @json($stats['is_active']);
    const PRICING = @json($pricing);
    const PERIOD_LABELS = @json(\App\Models\SubscriptionPlan::PERIOD_LABELS);

    function formatTsh(value) {
        return 'TSh ' + Math.round(value).toLocaleString('en-US');
    }

    function openPaymentModal(plan) {
        if (SUBSCRIPTION_ACTIVE) {
            alert('You already have an active subscription. You cannot change your plan until it expires.');
            return;
        }
        if (!PRICING[plan]) return;

        document.getElementById('modalPlan').value = plan;
        document.getElementById('modalPlanName').textContent = PRICING[plan].name;

        const select = document.getElementById('billingPeriod');
        select.innerHTML = '';
        Object.keys(PERIOD_LABELS).forEach(function (key) {
            const info = PRICING[plan].periods[key];
            if (!info || info.price <= 0) return;
            const option = document.createElement('option');
            option.value = key;
            option.textContent = PERIOD_LABELS[key] + (info.discount > 0 ? ' - Save ' + info.discount + '%' : '');
            select.appendChild(option);
        });

        document.getElementById('payButton').disabled = false;
        updateSummary();
        document.getElementById('paymentModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function updateSummary() {
        const plan = document.getElementById('modalPlan').value;
        const period = document.getElementById('billingPeriod').value;
        const info = PRICING[plan] && PRICING[plan].periods[period];
        document.getElementById('modalTotal').textContent = info ? formatTsh(info.price) : 'TSh 0';
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.getElementById('paymentModal').addEventListener('click', function (e) {
        if (e.target === this) closePaymentModal();
    });

    // Prevent double submits (each click would create a new PesaPal order).
    document.getElementById('paymentForm').addEventListener('submit', function () {
        const button = document.getElementById('payButton');
        button.disabled = true;
        button.innerHTML = '<i class="ti ti-loader"></i> Redirecting to PesaPal...';
    });
</script>

@endsection
