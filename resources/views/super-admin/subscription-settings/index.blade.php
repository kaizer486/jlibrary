@extends('layouts.super-admin')

@section('title', 'Subscription Settings')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i class="ti ti-refresh-dollar text-purple-600"></i> Subscription Commission Settings
        </h1>
        <p class="text-sm text-gray-500 mt-1">Set the platform's share of subscription payments (applies across the whole platform).</p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form method="POST" action="{{ route('super-admin.subscription-settings.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Platform Commission %
                </label>
                <div class="relative">
                    <input type="number" name="platform_commission_percent" step="0.01" min="0" max="100"
                           value="{{ old('platform_commission_percent', $platformPercent) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 text-2xl font-bold text-purple-600">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-2xl text-gray-400">%</span>
                </div>
                <p class="text-sm text-gray-500 mt-2">
                    The platform's share of every subscription payment. Uploaders keep the rest (up to {{ $maxUploaderPercent }}% max — since the platform takes {{ $platformPercent }}%).
                </p>
                @error('platform_commission_percent') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                <p class="text-sm text-amber-700">
                    <strong>How this works:</strong>
                    <br>When a user subscribes to books:
                    <br>• Each book's <em>subscription price × period multiplier</em> = <strong>book amount</strong>
                    <br>• Uploader's % (set by them on their book) = <strong>uploader's share</strong>
                    <br>• Platform % (this setting) = <strong>platform's share</strong>
                    <br>• Remainder (if uploader % + platform % < 100) = stays with the platform as unallocated
                </p>
            </div>

            <button type="submit"
                    class="w-full bg-purple-600 text-white py-3 rounded-xl font-semibold hover:bg-purple-700">
                <i class="ti ti-device-floppy"></i> Save Setting
            </button>
        </form>
    </div>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-700">
        <strong>Current:</strong> Platform takes <strong>{{ $platformPercent }}%</strong> — uploaders can take up to <strong>{{ $maxUploaderPercent }}%</strong> on their books.
    </div>
</div>
@endsection