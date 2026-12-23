@extends('layouts.app')

@section('title', 'Purchase Successful')

@section('content')
<div class="container mx-auto px-4 py-16 max-w-2xl">
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
        <div class="w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-4">
            <i class="ti ti-check text-4xl text-emerald-600"></i>
        </div>

        <h1 class="text-2xl font-bold" style="color: #1a1a2e;">Purchase Successful! </h1>
        <p class="text-sm mt-2" style="color: #6b7280;">You now own this book and can access it anytime.</p>

        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 mt-6">
            <p class="text-sm" style="color: #065f46;">
                <i class="ti ti-book"></i>
                <strong>{{ $book->title ?? 'Book' }}</strong> has been added to your library.
            </p>
        </div>

        @if($pin ?? null)
        <!-- PIN Card -->
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 mt-6 border-2 border-amber-300 text-center">
            <i class="ti ti-lock text-3xl text-amber-600 mb-2 block"></i>
            <p class="text-xs text-amber-700 font-medium uppercase tracking-wide mb-3">Your Secure Reading PIN</p>
            <div class="inline-flex gap-2">
                @foreach(str_split($pin) as $digit)
                    <span class="inline-flex items-center justify-center w-12 h-14 bg-white border-2 border-amber-400 rounded-lg text-2xl font-bold text-amber-700 shadow-sm">{{ $digit }}</span>
                @endforeach
            </div>
            <p class="text-xs text-amber-700 mt-3">
                Save this PIN. You'll need it the first time you open this book.
            </p>
        </div>
        @endif

        <div class="bg-gray-50 rounded-xl p-4 mt-6 text-left">
            <p class="text-xs text-gray-600 leading-relaxed">
                <i class="ti ti-info-circle text-purple-500"></i>
                <strong>Online reading only.</strong> This book cannot be downloaded. Access is restricted to your JLIBRARY account, and sharing your PIN or account may result in losing permission to read.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mt-6">
            <a href="{{ route('library.index') }}"
               class="flex-1 py-3 rounded-xl font-semibold text-center transition-all duration-300 hover:scale-[1.02]"
               style="background: #f3f4f6; color: #374151;">
                <i class="ti ti-library"></i> Go to Library
            </a>
            @if(isset($book) && $book)
            <a href="{{ route('library.pin', $book->id) }}"
               class="flex-1 py-3 rounded-xl font-semibold text-center transition-all duration-300 hover:scale-[1.02]"
               style="background: linear-gradient(135deg, #db570a, #e87a2a); color: white;">
                <i class="ti ti-eye"></i> Read Now
            </a>
            @endif
        </div>
    </div>
</div>
@endsection