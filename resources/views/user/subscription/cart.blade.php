@extends('layouts.app')

@section('title', 'Subscription Cart')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-5xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="ti ti-shopping-cart text-purple-600"></i>
                Subscription Cart
            </h1>
            <p class="text-sm text-gray-500 mt-1">Choose a reading period and check out. You'll get a PIN per book.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4 text-sm">{{ session('error') }}</div>
        @endif

        @if($books->isEmpty())
            <div class="bg-white rounded-xl p-12 text-center shadow-sm">
                <i class="ti ti-shopping-cart-off text-5xl text-gray-300 mb-3 block"></i>
                <h2 class="text-lg font-semibold text-gray-700 mb-1">Your subscription cart is empty</h2>
                <p class="text-sm text-gray-500 mb-4">Browse the library and add paid books to subscribe.</p>
                <a href="{{ route('library.index') }}" class="inline-flex items-center gap-2 bg-purple-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-purple-700">
                    <i class="ti ti-books"></i> Browse Library
                </a>
            </div>
        @else
            <div class="grid lg:grid-cols-3 gap-6">
                {{-- Books list --}}
                <div class="lg:col-span-2 space-y-3">
                    @foreach($books as $book)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
                            <div class="w-16 h-20 bg-purple-50 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($book->cover_image)
                                    <img src="{{ url('media/' . $book->cover_image) }}" class="w-full h-full object-cover" alt="{{ $book->title }}">
                                @else
                                    <i class="ti ti-book text-2xl text-purple-400"></i>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-800 truncate">{{ $book->title }}</h3>
                                <p class="text-xs text-gray-500">by {{ $book->author }}</p>
                                <div class="flex items-center gap-3 mt-1 text-xs text-gray-500">
                                    <span>Monthly: TSh {{ number_format($book->subscriptionPriceForPeriod('monthly'), 0) }}</span>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('user.subscription.cart.remove', $book->id) }}">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 px-2 py-1" title="Remove">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- Checkout sidebar --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 h-max sticky top-24">
                    <h2 class="font-semibold text-gray-800 mb-4">Choose period</h2>

                    <form method="POST" action="{{ route('user.subscription.cart.checkout') }}">
                        @csrf
                        <div class="space-y-2 mb-4">
                            <label class="flex items-center justify-between border rounded-lg p-3 cursor-pointer hover:bg-purple-50/50">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="period" value="weekly" checked>
                                    <span class="font-medium">Weekly</span>
                                    <span class="text-xs text-gray-500">7 days</span>
                                </span>
                                <span class="font-semibold text-purple-700">TSh {{ number_format($totals['weekly'], 0) }}</span>
                            </label>
                            <label class="flex items-center justify-between border rounded-lg p-3 cursor-pointer hover:bg-purple-50/50">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="period" value="monthly">
                                    <span class="font-medium">Monthly</span>
                                    <span class="text-xs text-gray-500">30 days</span>
                                </span>
                                <span class="font-semibold text-purple-700">TSh {{ number_format($totals['monthly'], 0) }}</span>
                            </label>
                            <label class="flex items-center justify-between border rounded-lg p-3 cursor-pointer hover:bg-purple-50/50">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="period" value="yearly">
                                    <span class="font-medium">Yearly</span>
                                    <span class="text-xs text-gray-500">365 days</span>
                                </span>
                                <span class="font-semibold text-purple-700">TSh {{ number_format($totals['yearly'], 0) }}</span>
                            </label>
                        </div>

                     <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition">
                       <i class="ti ti-credit-card"></i> Checkout with PesaPal
                        </button>
                    </form>

<form method="POST" action="{{ route('user.subscription.cart.clear') }}" class="mt-3">
    @csrf
    <button type="submit" class="w-full text-sm text-gray-500 hover:text-red-600">
        Clear cart
    </button>
</form>
                    <div class="mt-4 p-3 bg-purple-50 border border-purple-200 rounded-xl text-xs text-purple-800">
                        <p class="font-semibold mb-1.5 flex items-center gap-1">
                            <i class="ti ti-info-circle"></i> Before you pay
                        </p>
                        <ul class="space-y-1 pl-4 list-disc">
                            <li><strong>Online reading only</strong> — no PDF download</li>
                            <li><strong>Time-limited</strong> — access ends after the chosen period</li>
                            <li><strong>PIN-protected</strong>, one PIN per book, emailed to you after payment</li>
                            <li><strong>Device-limited</strong> — open on a new device requires re-entering the PIN</li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection