@extends('layouts.super-admin')

@section('title', 'Manage Users')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                <i class="ti ti-users text-purple-600"></i>
                Manage Users
            </h1>
            <p class="text-gray-500 text-sm mt-1">Manage all users across the platform</p>
        </div>
        <a href="{{ route('super-admin.users.create') }}" class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-5 py-2.5 rounded-xl hover:shadow-lg transition flex items-center gap-2 font-semibold">
            <i class="ti ti-plus"></i> Add New User
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border-l-4 border-purple-500 shadow-sm">
        <p class="text-gray-500 text-sm">Total Users</p>
        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalUsers) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-red-500 shadow-sm">
        <p class="text-gray-500 text-sm">Super Admins</p>
        <p class="text-2xl font-bold text-red-600">{{ number_format($superAdminCount) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-purple-500 shadow-sm">
        <p class="text-gray-500 text-sm">Admins</p>
        <p class="text-2xl font-bold text-purple-600">{{ number_format($adminCount) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-blue-500 shadow-sm">
        <p class="text-gray-500 text-sm">Inst. Admins</p>
        <p class="text-2xl font-bold text-blue-600">{{ number_format($institutionAdminCount) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-green-500 shadow-sm">
        <p class="text-gray-500 text-sm">With Institution</p>
        <p class="text-2xl font-bold text-green-600">{{ number_format($withInstitutionCount) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border-l-4 border-gray-500 shadow-sm">
        <p class="text-gray-500 text-sm">Without Institution</p>
        <p class="text-2xl font-bold text-gray-600">{{ number_format($withoutInstitutionCount) }}</p>
    </div>
</div>

<!-- Search and Filter Bar -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('super-admin.users.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative">
            <i class="ti ti-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" placeholder="Search by name or email..." value="{{ request('search') }}" 
                   class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-purple-500">
        </div>
        <div>
            <select name="role" class="px-4 py-2 border border-gray-200 rounded-lg bg-white min-w-[150px]">
                <option value="all">All Roles</option>
                <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>👑 Super Admin</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>🛡️ Admin</option>
                <option value="media_team" {{ request('role') == 'media_team' ? 'selected' : '' }}>🎨 Media Team</option>
                <option value="institution_admin" {{ request('role') == 'institution_admin' ? 'selected' : '' }}> Institution Admin</option>
                <option value="school_admin" {{ request('role') == 'school_admin' ? 'selected' : '' }}> School Admin</option>
                <option value="college_admin" {{ request('role') == 'college_admin' ? 'selected' : '' }}> College Admin</option>
                <option value="university_admin" {{ request('role') == 'university_admin' ? 'selected' : '' }}> University Admin</option>
                <option value="library_admin" {{ request('role') == 'library_admin' ? 'selected' : '' }}> Library Admin</option>
                
                <option value="librarian" {{ request('role') == 'librarian' ? 'selected' : '' }}> Librarian</option>
                <option value="instructor" {{ request('role') == 'instructor' ? 'selected' : '' }}> Instructor</option>
            
                <option value="author" {{ request('role') == 'author' ? 'selected' : '' }}> Author</option>
                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}> Member</option>
            </select>
        </div>
        <div>
            <select name="institution_status" class="px-4 py-2 border border-gray-200 rounded-lg bg-white min-w-[150px]">
                <option value="all">All Users</option>
                <option value="with_institution" {{ request('institution_status') == 'with_institution' ? 'selected' : '' }}>🏢 With Institution</option>
                <option value="without_institution" {{ request('institution_status') == 'without_institution' ? 'selected' : '' }}>👤 Without Institution</option>
            </select>
        </div>
        <div>
            <select name="institution_id" class="px-4 py-2 border border-gray-200 rounded-lg bg-white min-w-[150px]">
                <option value="all">All Institutions</option>
                @foreach($institutions as $inst)
                    <option value="{{ $inst->id }}" {{ request('institution_id') == $inst->id ? 'selected' : '' }}>{{ $inst->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">🔍 Filter</button>
        </div>
        <div>
            <a href="{{ route('super-admin.users.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition inline-block">Clear</a>
        </div>
    </form>
</div>

<!-- Users Table -->
@if($users->count() > 0)
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Institution</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                                <span class="text-white text-xs font-bold">{{ substr($user->full_name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-gray-800">{{ $user->full_name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @if($user->isSuperAdmin())
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">👑 Super Admin</span>
                        @elseif($user->isAdmin())
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">🛡️ Admin</span>
                        @elseif($user->isMediaTeam())
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700">🎨 Media Team</span>
                        @elseif($user->isAnyInstitutionAdmin())
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">🏢 Inst. Admin</span>
                        @elseif($user->role === 'librarian')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">📚 Librarian</span>
                        @elseif($user->role === 'instructor')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">👨‍🏫 Instructor</span>
                        @elseif($user->role === 'author')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">✍️ Author</span>
                        @elseif($user->role === 'researcher')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-cyan-100 text-cyan-700">🔬 Researcher</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">👤 Member</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->institution->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('super-admin.users.show', $user) }}" class="text-blue-600 hover:text-blue-800" title="View">
                                <i class="ti ti-eye"></i>
                            </a>
                            <a href="{{ route('super-admin.users.edit', $user) }}" class="text-green-600 hover:text-green-800" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>
                            @if(auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('super-admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete {{ $user->full_name }} permanently?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $users->appends(request()->query())->links() }}
</div>

@else
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <i class="ti ti-users text-6xl text-gray-400 mb-4 block"></i>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Users Found</h3>
    <p class="text-gray-500">Click "Add New User" to get started.</p>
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