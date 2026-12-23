@auth
    @php
        $subCartIds = session(\App\Services\SubscriptionCartService::SESSION_KEY, []);
        $inCart = in_array($book->id, is_array($subCartIds) ? $subCartIds : [], true);
        $subPrice = method_exists($book, 'subscriptionPriceForPeriod') ? $book->subscriptionPriceForPeriod('monthly') : 0;
        $canSubscribe = $book->isPaidItem()
            && !auth()->user()->hasPurchasedBook($book->id)
            && $subPrice > 0;
    @endphp

    @if($canSubscribe)
        <form method="POST" action="{{ route('user.subscription.cart.add', $book->id) }}" class="contents">
            @csrf
            @if($inCart)
                <button type="button" disabled
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gray-100 text-gray-500 text-sm font-semibold cursor-not-allowed">
                    <i class="ti ti-check"></i> In cart
                </button>
            @else
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-600 text-white text-sm font-semibold hover:shadow-lg transition">
                    <i class="ti ti-bookmark"></i> Subscribe · TSh {{ number_format($subPrice, 0) }}/mo
                </button>
            @endif
        </form>
    @endif
@endauth