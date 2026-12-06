@extends('layouts.super-admin')

@section('title', 'Add Institution')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('super-admin.institutions.index') }}" class="text-purple-600 hover:text-purple-700 flex items-center gap-2">
            <i class="ti ti-arrow-left"></i> Back to Institutions
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="ti ti-building-plus"></i> Add New Institution
            </h1>
            <p class="text-purple-200 text-sm mt-1">Register a new institution on the platform</p>
        </div>

        <form method="POST" action="{{ route('super-admin.institutions.store') }}" class="p-6">
            @csrf

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Institution Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Institution Code <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="institution_code" value="{{ old('institution_code') }}" required
                           maxlength="10" pattern="[A-Za-z0-9]{3,10}"
                           placeholder="e.g. SJUT or S0979"
                           style="text-transform: uppercase;"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500">
                    <p class="text-xs text-gray-500 mt-1">
                        3–10 letters/numbers. Students use this to log in. Locked permanently after the first student logs in.
                    </p>
                    @error('institution_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Institution Owner <span class="text-red-500">*</span>
                    </label>
                    <select name="owner_id" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 bg-white">
                        <option value="">— Select a user to be the owner —</option>
                        @foreach(\App\Models\User::whereNull('deleted_at')->orderBy('full_name')->get() as $u)
                            <option value="{{ $u->id }}" {{ old('owner_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->full_name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        This user becomes the institution's founder/owner. They can add other admins, enroll members, and manage everything.
                    </p>
                    @error('owner_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Institution Type <span class="text-red-500">*</span>
                    </label>
                    <select name="type" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl bg-white">
                        <option value="">Select Type</option>
                        <option value="school" {{ old('type') == 'school' ? 'selected' : '' }}>🏫 School</option>
                        <option value="college" {{ old('type') == 'college' ? 'selected' : '' }}>🎓 College</option>
                        <option value="university" {{ old('type') == 'university' ? 'selected' : '' }}>🏛️ University</option>
                        <option value="library" {{ old('type') == 'library' ? 'selected' : '' }}>📚 Library</option>
                        <option value="bookstore" {{ old('type') == 'bookstore' ? 'selected' : '' }}>📖 Bookstore</option>
                        
                    </select>
                    @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Phone Number
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        City
                    </label>
                    <input type="text" name="city" value="{{ old('city') }}" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Region
                    </label>
                    <input type="text" name="region" value="{{ old('region') }}" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Address
                    </label>
                    <textarea name="address" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Website
                    </label>
                    <input type="url" name="website" value="{{ old('website') }}" placeholder="https://example.com" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl bg-white">
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>⚠️ Suspended</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>❌ Inactive</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Subscription Plan <span class="text-red-500">*</span>
                    </label>
                    <select name="subscription_tier" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl bg-white">
                        <option value="basic" {{ old('subscription_tier') == 'basic' ? 'selected' : '' }}>📘 Basic</option>
                        <option value="premium" {{ old('subscription_tier') == 'premium' ? 'selected' : '' }}>📚 Premium</option>
                        <option value="enterprise" {{ old('subscription_tier') == 'enterprise' ? 'selected' : '' }}>🏢 Enterprise</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Max Users
                    </label>
                    <input type="number" name="max_users" value="{{ old('max_users', 100) }}" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Max Books
                    </label>
                    <input type="number" name="max_books" value="{{ old('max_books', 1000) }}" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl">
                </div>
            </div>

            <div class="flex gap-3 mt-8 pt-6 border-t">
                <button type="submit" class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-3 rounded-xl hover:shadow-lg transition font-semibold">
                    <i class="ti ti-building"></i> Create Institution
                </button>
                <a href="{{ route('super-admin.institutions.index') }}" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection