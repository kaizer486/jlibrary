<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookAccess;
use App\Services\BookPinService;
use App\Services\DeviceTrackerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookPinController extends Controller
{
    public function __construct(
        protected BookPinService $pins,
        protected DeviceTrackerService $devices
    ) {}

    /** Show PIN entry page. */
    public function show(Request $request, $bookId)
    {
        $user = Auth::user();
        $book = Book::find($bookId);
        if (!$book) abort(404, 'Book not found.');

        if (!$book->isPaidItem()) {
            return redirect()->route('library.read', $book->id);
        }

        if (!$user->hasPurchasedBook($book->id)) {
            return redirect()->route('library.show', $book->id)
                ->with('error', 'You need to purchase this book to read it.');
        }

        $access = BookAccess::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->first();

        if (!$access) {
            $access = $this->pins->ensurePinForPurchase($user, $book);
        }

        if ($access->isExpired()) {
            return redirect()->route('library.show', $book->id)
                ->with('error', 'Your access to this book has expired.');
        }

        // Trusted device skip: if this device is already trusted, go straight to reader.
        $token = $this->devices->peekToken($request);
        if ($token && $this->devices->isTrusted($user->id, $book->id, $token)) {
            $this->devices->setActiveDevice($access, $token);
            session(["pin_verified.{$book->id}" => true]);

            $device = \App\Models\BookTrustedDevice::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->where('device_token', $token)
                ->first();
            if ($device) $this->devices->touch($device);

            return redirect()->route('library.read', $book->id);
        }

        return view('library.pin-entry', compact('book', 'access'));
    }

    /** Verify PIN + register device + set active. */
    public function verify(Request $request, $bookId)
    {
        $user = Auth::user();
        $request->validate(['pin' => ['required', 'digits:4']]);

        $book = Book::find($bookId);
        if (!$book) abort(404, 'Book not found.');

        $access = BookAccess::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->first();

        if (!$access) {
            return redirect()->route('library.show', $book->id)
                ->with('error', 'You do not have access to this book.');
        }

        $result = $this->pins->verify($access, $request->input('pin'));
        if (!$result['ok']) {
            return back()->withErrors(['pin' => $result['message']])->withInput();
        }

        // PIN correct — now handle device trust
        $token = $this->devices->getOrCreateToken($request);

        // Register if under limit, else show device-limit page
        $registered = $this->devices->register($user, $book, $token, $request);
        if ($registered === null) {
            // Limit reached — redirect to device-limit page
            return redirect()->route('library.devices.limit', $book->id);
        }

        $this->devices->setActiveDevice($access, $token);
        session(["pin_verified.{$book->id}" => true]);

        return redirect()->route('library.read', $book->id)
            ->with('success', 'Device added. You can now read this book.');
    }

    /** Device limit reached page — list trusted devices + remove option. */
    public function deviceLimit(Request $request, $bookId)
    {
        $user = Auth::user();
        $book = Book::find($bookId);
        if (!$book) abort(404);

        $devices = $this->devices->devicesFor($user->id, $book->id);
        $currentToken = $this->devices->peekToken($request);

        return view('library.device-limit', compact('book', 'devices', 'currentToken'));
    }

    /** Manage devices page. */
    public function devices(Request $request, $bookId)
    {
        $user = Auth::user();
        $book = Book::find($bookId);
        if (!$book) abort(404);

        $devices = $this->devices->devicesFor($user->id, $book->id);
        $currentToken = $this->devices->peekToken($request);

        return view('library.devices', compact('book', 'devices', 'currentToken'));
    }

    /** Remove a trusted device. */
    public function removeDevice(Request $request, $bookId)
    {
        $user = Auth::user();
        $request->validate(['device_token' => ['required', 'string']]);

        $book = Book::find($bookId);
        if (!$book) abort(404);

        $this->devices->revoke($user->id, $book->id, $request->input('device_token'));

        return back()->with('success', 'Device removed.');
    }
}