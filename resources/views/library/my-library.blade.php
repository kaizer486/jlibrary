@extends('layouts.app')

@section('title', 'My Library')

@section('content')
@php
    $user = auth()->user();
    $subCartIds = session(\App\Services\SubscriptionCartService::SESSION_KEY, []);
    $subCartIds = is_array($subCartIds) ? $subCartIds : [];
@endphp

<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-6xl">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="ti ti-books text-purple-600"></i> My Library
                </h1>
                <p class="text-sm text-gray-500 mt-1">Your purchased books, subscriptions, and reading list.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('library.index') }}"
                   class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-xl transition text-sm font-medium">
                    <i class="ti ti-search"></i> Browse Library
                </a>
                <a href="{{ route('user.subscription.cart.index') }}"
                   class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl transition text-sm font-medium">
                    <i class="ti ti-shopping-cart"></i> Subscription Cart
                    @if(count($subCartIds) > 0)
                        <span class="bg-white/25 text-xs px-1.5 py-0.5 rounded-full">{{ count($subCartIds) }}</span>
                    @endif
                </a>
            </div>
        </div>

        {{-- ACTIVE SUBSCRIPTIONS --}}
        @if($subscriptionsActive->isNotEmpty())
            <section class="mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="ti ti-clock-bolt text-purple-600"></i> Active Subscriptions
                </h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($subscriptionsActive as $sub)
                        @php
                            $daysLeft = max(1, (int) ceil(now()->diffInDays($sub->expires_at, false)));
                            $periodLabel = $sub->subscription?->billing_period ?? 'monthly';
                        @endphp
                        <div class="bg-white rounded-xl shadow-sm border border-purple-100 p-4 flex gap-3">
                            <div class="w-16 h-20 bg-purple-50 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($sub->book && $sub->book->cover_image)
                                    <img src="{{ url('media/' . $sub->book->cover_image) }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <i class="ti ti-book text-2xl text-purple-400"></i>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $sub->book->title ?? 'Book unavailable' }}</h3>
                                <p class="text-xs text-gray-500 truncate">{{ $sub->book->author ?? '' }}</p>
                                <p class="text-xs text-purple-600 font-semibold mt-1">
                                    <i class="ti ti-clock"></i>
                                    {{ $daysLeft }} {{ Str::plural('day', $daysLeft) }} remaining
                                </p>
                                <p class="text-[10px] text-gray-400">{{ ucfirst($periodLabel) }} subscription</p>
                                <a href="{{ route('library.read', $sub->book_id) }}"
                                   class="mt-2 inline-flex items-center gap-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">
                                    <i class="ti ti-book-open"></i> Read now
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- EXPIRED SUBSCRIPTIONS --}}
        @if($subscriptionsExpired->isNotEmpty())
            <section class="mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="ti ti-clock-exclamation text-red-500"></i> Expired Subscriptions
                </h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($subscriptionsExpired as $sub)
                        @php
                            $inCart = in_array($sub->book_id, $subCartIds, true);
                        @endphp
                        <div class="bg-white rounded-xl shadow-sm border border-red-100 p-4 flex gap-3">
                            <div class="w-16 h-20 bg-red-50 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($sub->book && $sub->book->cover_image)
                                    <img src="{{ url('media/' . $sub->book->cover_image) }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <i class="ti ti-book text-2xl text-red-400"></i>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $sub->book->title ?? 'Book unavailable' }}</h3>
                                <p class="text-xs text-gray-500 truncate">{{ $sub->book->author ?? '' }}</p>
                                <p class="text-xs text-red-600 font-semibold mt-1">
                                    <i class="ti ti-lock"></i> Subscription expired
                                </p>
                                <p class="text-[10px] text-gray-400">Reading restricted</p>
                                @if($inCart)
                                    <a href="{{ route('user.subscription.cart.index') }}"
                                       class="mt-2 inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-3 py-1.5 rounded-lg text-xs font-semibold">
                                        <i class="ti ti-check"></i> In cart
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('user.subscription.cart.add', $sub->book_id) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="mt-2 inline-flex items-center gap-1 bg-gradient-to-r from-red-500 to-orange-500 hover:shadow-lg text-white px-3 py-1.5 rounded-lg text-xs font-semibold">
                                            <i class="ti ti-refresh"></i> Renew subscription
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ONE-TIME PURCHASES --}}
        @if($purchased->isNotEmpty())
            <section class="mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="ti ti-book-2 text-emerald-600"></i> Purchased Books
                </h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($purchased as $book)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-3">
                            <div class="w-16 h-20 bg-gray-50 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($book->cover_image)
                                    <img src="{{ url('media/' . $book->cover_image) }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <i class="ti ti-book text-2xl text-gray-400"></i>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $book->title }}</h3>
                                <p class="text-xs text-gray-500 truncate">{{ $book->author }}</p>
                                <p class="text-xs text-emerald-600 font-semibold mt-1">
                                    <i class="ti ti-infinity"></i> Lifetime access
                                </p>
                                <a href="{{ route('library.read', $book->id) }}"
                                   class="mt-2 inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">
                                    <i class="ti ti-book-open"></i> Continue reading
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- READING LIST --}}
        @if($reading->isNotEmpty())
            <section class="mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">Currently Reading</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($reading as $item)
                        @if($item->book)
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-3">
                                <div class="w-16 h-20 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($item->book->cover_image)
                                        <img src="{{ url('media/' . $item->book->cover_image) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <i class="ti ti-book text-2xl text-blue-400"></i>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $item->book->title }}</h3>
                                    <p class="text-xs text-gray-500 truncate">{{ $item->book->author }}</p>
                                    <div class="mt-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-blue-500" style="width: {{ $item->progress_percent ?? 0 }}%"></div>
                                    </div>
                                    <p class="text-[10px] text-gray-500 mt-1">{{ $item->progress_percent ?? 0 }}% complete</p>
                                    <a href="{{ route('library.read', $item->book->id) }}"
                                       class="mt-2 inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">
                                        <i class="ti ti-player-play"></i> Continue
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        {{-- COMPLETED --}}
        @if($completed->isNotEmpty())
            <section class="mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">Completed</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($completed as $item)
                        @if($item->book)
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-3">
                                <div class="w-16 h-20 bg-emerald-50 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($item->book->cover_image)
                                        <img src="{{ url('media/' . $item->book->cover_image) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <i class="ti ti-book text-2xl text-emerald-400"></i>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $item->book->title }}</h3>
                                    <p class="text-xs text-gray-500 truncate">{{ $item->book->author }}</p>
                                    <p class="text-xs text-emerald-600 font-semibold mt-1">
                                        <i class="ti ti-circle-check"></i> Completed
                                    </p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        {{-- WANT TO READ --}}
        @if($wantToRead->isNotEmpty())
            <section class="mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">Want to Read</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($wantToRead as $item)
                        @if($item->book)
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-3">
                                <div class="w-16 h-20 bg-yellow-50 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($item->book->cover_image)
                                        <img src="{{ url('media/' . $item->book->cover_image) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <i class="ti ti-book text-2xl text-yellow-400"></i>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $item->book->title }}</h3>
                                    <p class="text-xs text-gray-500 truncate">{{ $item->book->author }}</p>
                                    <a href="{{ route('library.read', $item->book->id) }}"
                                       class="mt-2 inline-flex items-center gap-1 bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">
                                        <i class="ti ti-book-open"></i> Start Reading
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Empty state --}}
        @if($subscriptionsActive->isEmpty() && $subscriptionsExpired->isEmpty() && $purchased->isEmpty() && $reading->isEmpty() && $completed->isEmpty() && $wantToRead->isEmpty())
            <div class="bg-white rounded-xl p-12 text-center shadow-sm">
                <i class="ti ti-books text-5xl text-gray-300 mb-3 block"></i>
                <h2 class="text-lg font-semibold text-gray-700 mb-1">Your library is empty</h2>
                <p class="text-sm text-gray-500 mb-4">Buy or subscribe to books to see them here.</p>
                <a href="{{ route('library.index') }}" class="inline-flex items-center gap-2 bg-purple-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-purple-700">
                    <i class="ti ti-books"></i> Browse Library
                </a>
            </div>
        @endif

    </div>
</div>
@endsection