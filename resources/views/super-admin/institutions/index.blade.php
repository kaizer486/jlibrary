@extends('layouts.super-admin')

@section('title', 'Manage Institutions')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                <i class="ti ti-building text-purple-600"></i>
                Manage Institutions
            </h1>
            <p class="text-gray-500 text-sm mt-1">Manage all institutions across the platform</p>
        </div>
        <a href="{{ route('super-admin.institutions.create') }}" class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-5 py-2.5 rounded-xl hover:shadow-lg transition flex items-center gap-2 font-semibold">
            <i class="ti ti-plus"></i> Add Institution
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border-l-4 border-purple-500 shadow-sm">
        <p class="text-gray-500 text-sm">Total Institutions</p>
        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalInstitutions) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-yellow-500 shadow-sm">
        <p class="text-gray-500 text-sm">Pending</p>
        <p class="text-2xl font-bold text-yellow-600">{{ number_format($pendingInstitutions) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-green-500 shadow-sm">
        <p class="text-gray-500 text-sm">Approved</p>
        <p class="text-2xl font-bold text-green-600">{{ number_format($approvedInstitutions) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-red-500 shadow-sm">
        <p class="text-gray-500 text-sm">Suspended</p>
        <p class="text-2xl font-bold text-red-600">{{ number_format($suspendedInstitutions) }}</p>
    </div>
</div>

<!-- Search and Filter Bar -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('super-admin.institutions.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative">
            <i class="ti ti-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" placeholder="Search by name, email, or city..." value="{{ request('search') }}" 
                   class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-purple-500">
        </div>
        <div>
            <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg bg-white">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>⚠️ Suspended</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>❌ Inactive</option>
            </select>
        </div>
        <div>
            <select name="type" class="px-4 py-2 border border-gray-200 rounded-lg bg-white">
                <option value="">All Types</option>
                <option value="school" {{ request('type') == 'school' ? 'selected' : '' }}>🏫 School</option>
                <option value="college" {{ request('type') == 'college' ? 'selected' : '' }}>🎓 College</option>
                <option value="university" {{ request('type') == 'university' ? 'selected' : '' }}>🏛️ University</option>
                <option value="library" {{ request('type') == 'library' ? 'selected' : '' }}>📚 Library</option>
                <option value="bookstore" {{ request('type') == 'bookstore' ? 'selected' : '' }}>📖 Bookstore</option>
               
            </select>
        </div>
        <div>
            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">🔍 Filter</button>
        </div>
        <div>
            <a href="{{ route('super-admin.institutions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition inline-block">Clear</a>
        </div>
    </form>
</div>

<!-- Institutions Table -->
@if($institutions->count() > 0)
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Institution</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Users</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($institutions as $inst)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                                <i class="ti ti-building text-white text-lg"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ Str::limit($inst->name, 30) }}</p>
                                <p class="text-xs text-gray-500">{{ $inst->city ?? 'No city' }}{{ $inst->city && $inst->region ? ', ' : '' }}{{ $inst->region ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $inst->type_label }}</td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-800">{{ $inst->email }}</p>
                        <p class="text-xs text-gray-500">{{ $inst->phone ?? 'No phone' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @if($inst->status === 'approved')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">✅ Approved</span>
                        @elseif($inst->status === 'pending')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">⏳ Pending</span>
                        @elseif($inst->status === 'suspended')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">⚠️ Suspended</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">❌ Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $inst->users_count ?? 0 }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                            {{ $inst->subscription_tier === 'premium' ? 'bg-purple-100 text-purple-700' : 
                               ($inst->subscription_tier === 'enterprise' ? 'bg-gold-100 text-gold-700' : 'bg-gray-100 text-gray-700') }}">
                            {{ ucfirst($inst->subscription_tier) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('super-admin.institutions.show', $inst) }}" class="text-blue-600 hover:text-blue-800" title="View">
                                <i class="ti ti-eye"></i>
                            </a>
                            <a href="{{ route('super-admin.institutions.edit', $inst) }}" class="text-green-600 hover:text-green-800" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>
                            @if($inst->status === 'pending')
                                <form method="POST" action="{{ route('super-admin.institutions.approve', $inst) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800" title="Approve">
                                        <i class="ti ti-check"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('super-admin.institutions.reject', $inst) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Reject">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </form>
                            @endif
                            @if($inst->status === 'approved')
                                <form method="POST" action="{{ route('super-admin.institutions.suspend', $inst) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-orange-600 hover:text-orange-800" title="Suspend">
                                        <i class="ti ti-ban"></i>
                                    </button>
                                </form>
                            @endif
                         <form method="POST" action="{{ route('super-admin.institutions.destroy', $inst) }}"
      class="inline"
      onsubmit="return confirm('PERMANENTLY delete {{ addslashes($inst->name) }}?\n\n• All its books will be removed\n• Pending orders will be cancelled\n• Members will be detached & notified\n• This cannot be undone')">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete Institution">
        <i class="ti ti-trash"></i>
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

<div class="mt-6">
    {{ $institutions->appends(request()->query())->links() }}
</div>

@else
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <i class="ti ti-building text-6xl text-gray-400 mb-4 block"></i>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Institutions Found</h3>
    <p class="text-gray-500">Click "Add Institution" to get started.</p>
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