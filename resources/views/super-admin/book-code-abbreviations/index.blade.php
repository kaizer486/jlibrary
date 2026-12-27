@extends('layouts.super-admin')

@section('title', 'Book Code Abbreviations')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i class="ti ti-hash text-purple-600"></i> Book Code Abbreviations
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Abbreviations used at the start of auto-generated book codes.
            Example: <code class="bg-gray-100 px-1 rounded">BIOS</code> for Biological Sciences →
            <code class="bg-gray-100 px-1 rounded">BIOS-UDSM-0001</code>.
            Leave a field blank to fall back to <code class="bg-gray-100 px-1 rounded">GEN</code>.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            <i class="ti ti-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('super-admin.book-code-abbreviations.update') }}">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase w-44">Abbreviation</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase w-56">Code preview</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($labels as $slug => $label)
                        @php $abbr = $existing[$slug] ?? ''; @endphp
                        <tr>
                            <td class="px-4 py-2 text-gray-700">
                                <p class="font-medium">{{ $label }}</p>
                                <p class="text-[10px] text-gray-400 font-mono">{{ $slug }}</p>
                            </td>
                            <td class="px-4 py-2">
                                <input type="text"
                                       name="abbreviations[{{ $slug }}]"
                                       value="{{ $abbr }}"
                                       maxlength="16"
                                       placeholder="GEN"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm uppercase font-mono">
                            </td>
                            <td class="px-4 py-2 text-gray-500 text-xs font-mono">
                                {{ $abbr ?: 'GEN' }}-{INST}-0001
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex gap-3 mt-4">
            <button type="submit"
                    class="flex-1 bg-purple-600 text-white py-3 rounded-xl font-semibold hover:bg-purple-700 flex items-center justify-center gap-2">
                <i class="ti ti-device-floppy"></i> Save Abbreviations
            </button>
            <a href="{{ route('super-admin.dashboard') }}"
               class="px-5 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection