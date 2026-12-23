@extends('layouts.app')

@section('title', 'Device Limit Reached — ' . $book->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-10">
    <div class="container mx-auto px-4 max-w-2xl">

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="ti ti-device-mobile-message text-3xl text-amber-600"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Device Limit Reached</h1>
                <p class="text-sm text-gray-500 mt-2">
                    You already have <strong>{{ $devices->count() }}</strong> trusted devices for
                    <strong>{{ $book->title }}</strong>. Remove one below to add this device.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl divide-y">
                @foreach($devices as $device)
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
                @endforeach
            </div>

            <div class="mt-6 flex justify-center">
                <a href="{{ route('library.pin', $book->id) }}"
                   class="px-6 py-2.5 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700">
                    Try again after removing a device
                </a>
            </div>

            <p class="text-xs text-gray-400 text-center mt-4">
                Tip: only 2 devices can be trusted per book to prevent sharing. Only one device can read at a time.
            </p>
        </div>

    </div>
</div>
@endsection