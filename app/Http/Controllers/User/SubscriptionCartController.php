<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Services\PesapalService;
use App\Services\SubscriptionCartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SubscriptionCartController extends Controller
{
    public const PERIODS = ['weekly', 'monthly', 'yearly'];

    public function __construct(
        protected SubscriptionCartService $cart
    ) {}

    public function index()
    {
        $books = $this->cart->books();

        $totals = [];
        foreach (self::PERIODS as $p) {
            $totals[$p] = $this->cart->totalForPeriod($p);
        }

        return view('user.subscription.cart', [
            'books' => $books,
            'totals' => $totals,
            'periods' => self::PERIODS,
        ]);
    }

    public function add(Request $request, $book)
    {
        $bookModel = Book::find($book);
        if (!$bookModel) abort(404);

        // Skip free books
        if (!$bookModel->isPaidItem()) {
            return back()->with('error', 'Free books are already accessible without a subscription.');
        }

        // Skip if already owned outright
        if (auth()->user()->hasPurchasedBook($bookModel->id)) {
            return back()->with('error', 'You already own this book.');
        }

        $this->cart->add($bookModel->id);

        return redirect()->route('user.subscription.cart.index')
            ->with('success', 'Book added to subscription cart.');
    }

    public function remove($book)
    {
        $this->cart->remove((int) $book);
        return redirect()->route('user.subscription.cart.index')->with('success', 'Book removed.');
    }

    public function clear()
    {
        $this->cart->clear();
        return redirect()->route('user.subscription.cart.index')->with('success', 'Cart cleared.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'period' => ['required', 'in:' . implode(',', self::PERIODS)],
        ]);

        $user = auth()->user();
        $books = $this->cart->books();

        if ($books->isEmpty()) {
            return back()->with('error', 'Your subscription cart is empty.');
        }

        // Filter out books the user already owns lifetime
        $bookIds = $books->filter(fn($b) => !$user->hasPurchasedBook($b->id))
                          ->pluck('id')->all();

        if (empty($bookIds)) {
            return back()->with('error', 'All books in your cart are already owned.');
        }

        $period = $request->period;
        $amount = $this->cart->totalForPeriod($period);

        if ($amount < 1) {
            return back()->with('error', 'Total amount is invalid.');
        }

        try {
            [$subscription, $payment] = DB::transaction(function () use ($user, $bookIds, $period, $amount) {
                $subscription = Subscription::create([
                    'subscribable_type' => \App\Models\User::class,
                    'subscribable_id'   => $user->id,
                    'institution_id'    => null,
                    'plan'              => 'per_book',
                    'amount'            => $amount,
                    'status'            => 'pending',
                    'payment_status'    => 'pending',
                    'payment_method'    => 'pesapal',
                    'billing_period'    => $period,
                    'auto_renew'        => false,
                ]);

                $payment = SubscriptionPayment::create([
                    'subscription_id' => $subscription->id,
                    'invoice_number'  => SubscriptionPayment::generateInvoiceNumber(),
                    'amount'          => $amount,
                    'currency'        => 'TZS',
                    'status'          => 'pending',
                    'payment_method'  => 'pesapal',
                    'notes'           => json_encode([
                        'book_ids' => $bookIds,
                        'period'   => $period,
                        'type'     => 'user_books',
                    ]),
                ]);

                return [$subscription, $payment];
            });
        } catch (\Throwable $e) {
            Log::error('Subscription cart checkout failed: ' . $e->getMessage());
            return back()->with('error', 'Could not create subscription. Please try again.');
        }

        try {
            $pesapal = app(PesapalService::class);

            $result = $pesapal->submitOrder([
                'id'              => $payment->invoice_number,
                'currency'        => 'TZS',
                'amount'          => $amount,
                'description'     => Str::limit('JLIBRARY book subscription (' . count($bookIds) . ' books, ' . $period . ')', 95, ''),
                'callback_url'    => route('pesapal.callback'),
                'billing_address' => $pesapal->buildBillingAddress($user),
            ]);
        } catch (\Throwable $e) {
            Log::error('PesaPal submit failed: ' . $e->getMessage());
            $result = ['success' => false, 'message' => 'Could not reach PesaPal.'];
        }

        if (!empty($result['success']) && !empty($result['redirect_url']) && !empty($result['order_tracking_id'])) {
            $payment->update(['transaction_reference' => $result['order_tracking_id']]);
            $subscription->markPaymentPending($result['order_tracking_id'], 'pesapal');

            // Clear cart only when payment is confirmed? — actually clear now to prevent stale cart confusion.
            // If payment fails, user can re-add. Simpler UX.
            $this->cart->clear();

            return redirect()->away($result['redirect_url']);
        }

        $subscription->markPaymentFailed($result['message'] ?? 'PesaPal failed');

        return back()->with('error', $result['message'] ?? 'Could not initiate payment. Please try again.');
    }
}