@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 to-indigo-50 py-12">
    <div class="container mx-auto px-4 max-w-lg">

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-100 to-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="ti ti-lock text-3xl text-amber-600"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Enter Your Reading PIN</h1>
                <p class="text-sm text-gray-500 mt-1">
                    <span class="font-semibold text-purple-600">{{ $book->title }}</span>
                </p>
            </div>

            @if($access->isLocked())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4 text-center">
                    <i class="ti ti-clock-x text-2xl text-red-600 mb-1 block"></i>
                    <p class="text-sm text-red-700">
                        Too many wrong attempts. PIN entry is locked until
                        <strong>{{ $access->locked_until->format('H:i') }}</strong>.
                    </p>
                </div>
            @else
                <p class="text-sm text-gray-500 text-center mb-6">
                    Enter the 4-digit PIN you received in your purchase confirmation email.
                </p>

                <form method="POST" action="{{ route('library.pin.verify', $book->id) }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">4-Digit PIN</label>
                        <input type="text"
                               name="pin"
                               inputmode="numeric"
                               pattern="\d{4}"
                               maxlength="4"
                               autocomplete="off"
                               autofocus
                               placeholder="••••"
                               class="w-full px-4 py-4 text-center text-3xl font-bold tracking-[1rem] border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                        @error('pin')
                            <p class="text-red-600 text-sm mt-2 text-center">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition">
                        Unlock Book
                    </button>
                </form>
            @endif
<div class="text-center mt-4 text-xs text-gray-500">
    <a href="{{ route('library.devices', $book->id) }}" class="text-purple-500 hover:underline">
        <i class="ti ti-device-desktop"></i> Manage trusted devices
    </a>
</div>
            <div class="text-center mt-6 text-xs text-gray-400">
                Lost your PIN? Contact
                <a href="mailto:info@jlibrary.co.tz" class="text-purple-500 hover:underline">info@jlibrary.co.tz</a>
            </div>
        </div>

    </div>
</div>
@endsection