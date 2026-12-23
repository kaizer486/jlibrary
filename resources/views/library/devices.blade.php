@extends('layouts.app')

@section('title', 'Trusted Devices — ' . $book->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-10">
    <div class="container mx-auto px-4 max-w-2xl">

        <div class="mb-6">
            <a href="{{ route('library.read', $book->id) }}" class="text-purple-600 hover:underline text-sm">
                <i class="ti ti-arrow-left"></i> Back to reader
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-2">Trusted Devices</h1>
            <p class="text-sm text-gray-500 mt-1">
                For <strong>{{ $book->title }}</strong>. You can trust up to 2 devices. Only one device can read at a time.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm divide-y">
            @forelse($devices as $device)
                <div class="p-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-800">
                            {{ $device->device_label ?? 'Unknown device' }}
                            @if($device->device_token === $currentToken)
                                <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] bg-emerald-100 text-emerald-700 font-semibold uppercase">This device</span>
                            @endif
                        </p>
                        <p class="text-xs text-gray-500 truncate">
                            Last used: {{ $device->last_used_at?->format('M j, Y H:i') ?? 'Never' }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('library.devices.remove', $book->id) }}" onsubmit="return confirm('Remove this device? It will need a PIN next time.');">
                        @csrf
                        <input type="hidden" name="device_token" value="{{ $device->device_token }}">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold">
                            <i class="ti ti-trash"></i> Remove
                        </button>
                    </form>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500">
                    <i class="ti ti-device-desktop-off text-3xl mb-2 block opacity-40"></i>
                    <p>No trusted devices yet.</p>
                </div>
            @endforelse
        </div>

        <p class="text-xs text-gray-400 mt-4">
            Removing a device means it will need your PIN again the next time it opens this book.
        </p>

    </div>
</div>
@endsection