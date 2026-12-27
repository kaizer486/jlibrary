@extends('layouts.super-admin')

@section('title', 'Institution Creation Requests')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">🏛️ Institution Creation Requests</h1>
            <p class="text-gray-500 text-sm mt-1">Manage requests from users who want to create institutions</p>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-gray-500">
        <p class="text-gray-500 text-sm">Total Requests</p>
        <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-yellow-500">
        <p class="text-gray-500 text-sm">Pending</p>
        <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-green-500">
        <p class="text-gray-500 text-sm">Approved</p>
        <p class="text-2xl font-bold text-green-600">{{ $stats['approved'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-red-500">
        <p class="text-gray-500 text-sm">Rejected</p>
        <p class="text-2xl font-bold text-red-600">{{ $stats['rejected'] ?? 0 }}</p>
    </div>
</div>

<!-- Search & Filters -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" placeholder="Search by institution name or user email..." 
                   value="{{ request('search') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-purple-500">
                <option value="all">All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
            </select>
        </div>
        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition flex items-center gap-2">
            <i class="ti ti-search"></i> Filter
        </button>
        <a href="{{ route('super-admin.institution-requests.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition flex items-center gap-2">
            <i class="ti ti-x"></i> Clear
        </a>
    </form>
</div>

<!-- Requests Table -->
@if($requests->count() > 0)
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Institution</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($requests as $request)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-medium text-gray-900">{{ $request->name }}</p>
                            @if($request->city)
                                <p class="text-xs text-gray-500">{{ $request->city }}{{ $request->region ? ', ' . $request->region : '' }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($request->user)
                            <div>
                                <p class="text-sm text-gray-800">{{ $request->user->full_name }}</p>
                                <p class="text-xs text-gray-500">{{ $request->user->email }}</p>
                            </div>
                        @else
                            <div>
                                <p class="text-sm text-red-500">⚠️ User Deleted</p>
                                <p class="text-xs text-gray-400">User no longer exists</p>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($request->type == 'new') bg-blue-100 text-blue-700
                            @elseif($request->type == 'update') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ $request->type_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($request->status == 'pending')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                ⏳ Pending
                            </span>
                        @elseif($request->status == 'approved')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                ✅ Approved
                            </span>
                        @elseif($request->status == 'rejected')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                ❌ Rejected
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                {{ ucfirst($request->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $request->created_at->format('M d, Y') }}</td>
                                       <td class="px-6 py-4 text-sm">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('super-admin.institution-requests.show', $request->id) }}" class="text-purple-600 hover:text-purple-800 transition inline-flex items-center gap-1">
                                <i class="ti ti-eye"></i> View
                            </a>

                            <form method="POST"
                                  action="{{ route('super-admin.institution-requests.destroy', $request->id) }}"
                                  onsubmit="return confirm('Delete request from {{ addslashes($request->name) }}? This cannot be undone.')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition inline-flex items-center gap-1">
                                    <i class="ti ti-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $requests->links() }}</div>
@else
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <i class="ti ti-file-plus text-6xl text-gray-400 mb-4 block"></i>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Requests Found</h3>
    <p class="text-gray-500">No institution creation requests have been submitted yet.</p>
</div>
@endif

{{-- Institution admin promotion popup --}}
@if(session('institution_admin_promotion'))
    @php $pop = session('institution_admin_promotion'); @endphp
    <div id="promotionModal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4" style="backdrop-filter: blur(3px);">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden">

            <div class="bg-gradient-to-r from-orange-500 to-amber-500 px-6 py-4">
                <h3 class="text-white font-bold text-lg flex items-center gap-2">
                    <i class="ti ti-crown"></i> Institution Admin Created
                </h3>
                <p class="text-orange-100 text-sm mt-1">Share these login details with the user — they won't see this again</p>
            </div>

            <div class="p-6">
                <div class="bg-gray-50 rounded-xl p-4 mb-4">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">New Institution Admin</p>
                    <p class="font-bold text-gray-800">{{ $pop['user_name'] }}</p>
                    <p class="text-sm text-gray-500">{{ $pop['user_email'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $pop['institution_name'] }} ({{ $pop['institution_code'] }})</p>
                </div>

                <div class="bg-amber-50 border-2 border-amber-400 rounded-xl p-4 mb-4 text-center">
                    <p class="text-xs text-amber-700 uppercase tracking-wider font-bold mb-1">Login Format</p>
                    <p id="popLoginFormat" class="font-mono font-bold text-base text-gray-900 break-all">{{ $pop['login_format'] }}</p>
                </div>

                <div class="bg-red-50 border-2 border-red-400 rounded-xl p-4 mb-4 text-center">
                    <p class="text-xs text-red-700 uppercase tracking-wider font-bold mb-1">Temporary Password</p>
                    <p id="popTempPassword" class="font-mono font-bold text-lg text-gray-900">{{ $pop['temporary_password'] }}</p>
                    <p class="text-xs text-red-600 mt-2">User must change this on first login</p>
                </div>

                @if(!empty($pop['email_sent']))
                    <div class="bg-green-50 border border-green-300 rounded-lg p-3 text-sm text-green-700 mb-4">
                        <i class="ti ti-check-circle"></i> Email sent successfully to {{ $pop['user_email'] }}.
                        <br><span class="text-xs">You can also share via WhatsApp/SMS if faster.</span>
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-400 rounded-lg p-3 text-sm text-yellow-800 mb-4">
                        <i class="ti ti-alert-triangle"></i> Email could not be sent — <strong>share these details with the user manually</strong> via WhatsApp/SMS.
                    </div>
                @endif

                <div class="flex gap-2">
                    <button type="button" onclick="copyAllPromotionInfo()"
                            class="flex-1 bg-purple-600 text-white py-2.5 rounded-xl font-semibold hover:bg-purple-700 transition flex items-center justify-center gap-2">
                        <i class="ti ti-copy"></i> Copy All
                    </button>
                    <button type="button" onclick="copyPromotionLogin()"
                            class="flex-1 bg-amber-500 text-white py-2.5 rounded-xl font-semibold hover:bg-amber-600 transition flex items-center justify-center gap-2">
                        <i class="ti ti-login"></i> Copy Login Only
                    </button>
                    <button type="button" onclick="closePromotionModal()"
                            class="bg-gray-200 text-gray-700 px-4 py-2.5 rounded-xl font-semibold hover:bg-gray-300 transition">
                        Close
                    </button>
                </div>

                <p class="text-xs text-gray-400 text-center mt-3">
                    Once you close this popup, the temporary password is no longer visible.
                </p>
            </div>
        </div>
    </div>

    <script>
        function copyPromotionLogin() {
            const text = `{{ $pop['login_format'] }}`;
            navigator.clipboard.writeText(text).then(() => {
                alert('Login format copied:\n' + text);
            });
        }

        function copyAllPromotionInfo() {
            const text = `Hi {{ $pop['user_name'] }},

Your JLIBRARY institution admin account is ready.

Institution: {{ $pop['institution_name'] }}
Login Format: {{ $pop['login_format'] }}
Temporary Password: {{ $pop['temporary_password'] }}

How to log in:
1. Go to {{ route('login') }}
2. Click "Institution Login"
3. Enter your login format: {{ $pop['login_format'] }}
4. Enter the temporary password above
5. Change your password when prompted

Share this securely. Don't forward it.`;

            navigator.clipboard.writeText(text).then(() => {
                alert('Full login details copied — paste into WhatsApp/SMS/Email.');
            });
        }

        function closePromotionModal() {
            document.getElementById('promotionModal').remove();
        }
    </script>
@endif
@endsection