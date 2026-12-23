@extends('emails.layouts.email')

@section('content')
<!-- Success Icon -->
<div class="text-center mb-6">
    <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-emerald-100 rounded-2xl flex items-center justify-center mx-auto">
        <i class="ti ti-circle-check text-4xl text-green-600"></i>
    </div>
</div>

<h1 class="text-2xl font-bold text-gray-800 mb-2 text-center">Thank You for Your Purchase! 🛍️</h1>
<p class="text-gray-500 text-center mb-6">Your payment has been successfully processed.</p>

<!-- Book Details Card -->
<div class="bg-white rounded-xl p-5 mb-6 border border-gray-200 shadow-sm">
    <div class="flex gap-4">
        <div class="w-20 h-20 bg-gradient-to-br from-purple-100 to-indigo-100 rounded-xl flex items-center justify-center">
            <i class="ti ti-book text-3xl text-purple-600"></i>
        </div>
        <div class="flex-1">
            <h3 class="font-bold text-gray-800 text-lg">{{ $bookTitle }}</h3>
            <p class="text-gray-500 text-sm">by {{ $bookAuthor }}</p>
            <div class="flex items-center gap-4 mt-2">
                <span class="text-sm font-semibold text-purple-600">TSh {{ number_format($amount, 2) }}</span>
                <span class="text-xs text-gray-400">Lifetime Access</span>
            </div>
        </div>
    </div>
    <div class="border-t border-gray-100 mt-4 pt-3">
        <div class="flex justify-between text-xs">
            <span class="text-gray-500">Transaction ID:</span>
            <span class="text-gray-700 font-mono">{{ $transactionId }}</span>
        </div>
    </div>
</div>

@if($pin)
<!-- PIN Card -->
<div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 mb-6 border-2 border-amber-300 text-center">
    <i class="ti ti-lock text-4xl text-amber-600 mb-2 block"></i>
    <p class="text-sm text-amber-700 font-medium uppercase tracking-wide mb-2">Your Secure Reading PIN</p>
    <div class="inline-flex gap-2">
        @foreach(str_split($pin) as $digit)
            <span class="inline-flex items-center justify-center w-12 h-14 bg-white border-2 border-amber-400 rounded-lg text-2xl font-bold text-amber-700 shadow-sm">{{ $digit }}</span>
        @endforeach
    </div>
    <p class="text-xs text-amber-700 mt-3">
        Keep this PIN private. You'll need it the first time you open the book, and any time you read from a new device.
    </p>
</div>
@endif

<!-- Instructions -->
<div class="bg-gray-50 rounded-xl p-5 mb-6">
    <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
        <i class="ti ti-info-circle text-purple-600"></i>
        How to read your book
    </h3>
    <ol class="space-y-2 text-sm text-gray-600 list-decimal pl-5">
        <li>Click the "Read Now" button below.</li>
        <li>Sign in to your JLIBRARY account if you aren't already logged in.</li>
        <li>Enter your 4-digit PIN when prompted.</li>
        <li>Start reading online, your progress is saved automatically.</li>
    </ol>
    <p class="text-xs text-gray-500 mt-3">
        <strong>Note:</strong> This book is for online reading only. Downloading is not allowed, and sharing access may result in losing your permission.
    </p>
</div>

<!-- CTA Button (Read only) -->
<div class="flex justify-center">
    <a href="{{ route('library.pin', $bookId) }}" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-3 rounded-xl font-semibold text-center hover:shadow-lg transition inline-flex items-center justify-center gap-2">
        <i class="ti ti-eye"></i>
        Read Your Book
    </a>
</div>

<!-- Support -->
<p class="text-center text-xs text-gray-400 mt-6">
    Need help? Contact us at <a href="mailto:support@jlibrary.com" class="text-purple-500">support@jlibrary.com</a>
</p>
@endsection