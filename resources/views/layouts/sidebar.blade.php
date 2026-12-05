<!-- Sidebar -->
<aside id="sidebar" class="fixed left-0 top-0 z-[1000] h-screen w-[280px] bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-white transition-all duration-300 shadow-2xl overflow-y-auto overflow-x-hidden border-r border-white/10" style="overscroll-behavior: contain; max-width: 280px;">
    @php
        $user = auth()->user();
    @endphp

    <!-- Logo -->
    <div class="flex items-center justify-between p-4 border-b border-white/10">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
           <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="h-10 w-auto rounded-3xl">
            <span class="text-xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">JLIBRARY</span>
        </a>
        <button id="close-sidebar" class="lg:hidden text-gray-400 hover:text-white">
            <i class="ti ti-x text-2xl"></i>
        </button>
    </div>

    <!-- User Info -->
    <div class="p-4 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center shadow-lg overflow-hidden flex-shrink-0">
                @if($user->avatar)
                    <img src="{{ url('media/' . $user->avatar) }}" class="w-full h-full object-cover" alt="Avatar">
                @else
                    <i class="ti ti-user text-white text-lg"></i>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-sm text-white truncate">{{ $user->full_name }}</p>
                <p class="text-xs text-gray-400 truncate">
                    {{-- Single source of truth — same priority chain as everywhere else --}}
                    {{ $user->getRoleLabel() }}
                </p>
            </div>
        </div>
    </div>   
    
    <!-- Navigation -->
    <nav class="flex-1 py-4">
        <div class="px-3 mb-2">
            <p class="text-xs text-gray-500 uppercase tracking-wider">Main Menu</p>
        </div>
        
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="ti ti-dashboard text-indigo-400 text-xl"></i>
            <span>Dashboard</span>
        </a>

        <!-- REGULAR USER MENUS -->
        <a href="{{ route('library.index') }}" class="nav-item {{ (request()->routeIs('library.*') && !request()->routeIs('library.my-library') && !request()->routeIs('library.orders.index') && !request()->routeIs('library.order.show')) ? 'active' : '' }}">
            <i class="ti ti-books text-blue-400 text-xl"></i>
            <span>Library</span>
        </a>

        <!-- My Orders (hardcopy orders + softcopy purchases) -->
        <a href="{{ route('library.orders.index') }}" class="nav-item {{ request()->routeIs('library.orders.index') || request()->routeIs('library.order.show') ? 'active' : '' }}">
            <i class="ti ti-truck-delivery text-orange-400 text-xl"></i>
            <span>My Orders</span>
            @php
                try {
                    $myPendingOrders = \App\Models\Order::where('user_id', Auth::id())->where('status', 'pending')->count();
                } catch (\Exception $e) {
                    $myPendingOrders = 0;
                }
            @endphp
            @if($myPendingOrders > 0)
                <span class="ml-auto bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full flex-shrink-0">{{ $myPendingOrders }}</span>
            @endif
        </a>

       {{-- AI Assistant (disabled) --}}
{{-- <a href="{{ route('ai.chat') }}" class="nav-item {{ request()->routeIs('ai.*') ? 'active' : '' }}"> --}}
{{--     <i class="ti ti-robot text-purple-400 text-xl"></i> --}}
{{--     <span>AI Assistant</span> --}}
{{-- </a> --}}

{{-- My Borrowings --}}
<a href="{{ route('my.borrowings') }}" class="nav-item {{ request()->routeIs('my.borrowings') ? 'active' : '' }}">
    <i class="ti ti-book-2 text-indigo-400 text-xl"></i>
    <span>My Borrowings</span>
    @php
        try {
            $myActiveBorrowings = \App\Models\Borrowing::where('user_id', Auth::id())
                ->where('status', 'borrowed')
                ->count();
        } catch (\Exception $e) {
            $myActiveBorrowings = 0;
        }
    @endphp
    @if($myActiveBorrowings > 0)
        <span class="ml-auto bg-indigo-500 text-white text-xs px-2 py-0.5 rounded-full flex-shrink-0">
            {{ $myActiveBorrowings }}
        </span>
    @endif
</a>

        <!-- ========================================== -->
        <!-- INSTITUTION SECTION - PERSISTENT STATE     -->
        <!-- ========================================== -->
        <div x-data="{ 
                open: localStorage.getItem('institutionOpen') === 'true',
                toggle() {
                    this.open = !this.open;
                    localStorage.setItem('institutionOpen', this.open);
                }
            }" 
            x-init="localStorage.setItem('institutionOpen', open)"
            class="px-6 mt-4 mb-2">
            
            <button @click="toggle()" class="w-full flex items-center justify-between text-xs text-gray-300 uppercase tracking-wider hover:text-white transition group">
                <span class="flex items-center gap-2 min-w-0">
                    <i class="ti ti-building-community text-indigo-400 text-sm group-hover:text-indigo-300 transition flex-shrink-0"></i>
                    <span class="font-medium truncate">Institution</span>
                </span>
                <i class="ti ti-chevron-down text-gray-400 text-xs transition-transform duration-200 group-hover:text-white flex-shrink-0" :class="{'rotate-180': open}"></i>
            </button>
            
            <div x-show="open" x-collapse.duration.300ms class="mt-2 space-y-1">
                <a href="{{ route('my.institution') }}" 
                   class="nav-item {{ request()->routeIs('my.institution') ? 'active' : '' }} hover:bg-white/5">
                    <i class="ti ti-building text-indigo-400 text-xl"></i>
                    <span class="text-gray-300">My Institution</span>
                </a>
                
                <a href="{{ route('discover.institutions') }}" 
                   class="nav-item {{ request()->routeIs('discover.institutions') ? 'active' : '' }} hover:bg-white/5">
                    <i class="ti ti-building-community text-cyan-400 text-xl"></i>
                    <span class="text-gray-300">Discover</span>
                </a>
                
                <a href="{{ route('institution.create-request') }}" 
                   class="nav-item {{ request()->routeIs('institution.create-request') ? 'active' : '' }} hover:bg-white/5">
                    <i class="ti ti-file-plus text-emerald-400 text-xl"></i>
                    <span class="text-gray-300">Register Institution</span>
                </a>
            </div>
        </div>

        <!-- ========================================== -->
<!-- ARTICLES & RESEARCH - COLLAPSIBLE          -->
<!-- ========================================== -->
<div x-data="{ 
        open: localStorage.getItem('articlesOpen') === 'true',
        toggle() {
            this.open = !this.open;
            localStorage.setItem('articlesOpen', this.open);
        }
    }" 
    x-init="localStorage.setItem('articlesOpen', open)"
    class="px-6 mt-4 mb-2">
    
    <button @click="toggle()" class="w-full flex items-center justify-between text-sm text-gray-300 tracking-wide hover:text-white transition group">
        <span class="flex items-center gap-2 min-w-0">
            <i class="ti ti-file-text text-teal-400 text-lg group-hover:text-teal-300 transition flex-shrink-0"></i>
            <span class="font-normal truncate">Articles &amp; Research</span>
        </span>
        <i class="ti ti-chevron-down text-gray-400 text-sm transition-transform duration-200 group-hover:text-white flex-shrink-0" :class="{'rotate-180': open}"></i>
    </button>
    
    <div x-show="open" x-collapse.duration.300ms class="mt-2 space-y-1">

        {{-- Publish Article --}}
        <a href="{{ route('articles.create') }}" 
           class="nav-item {{ request()->routeIs('articles.create') ? 'active' : '' }} hover:bg-white/5">
            <i class="ti ti-cloud-upload text-emerald-400 text-xl"></i>
            <span class="text-gray-300">Publish Article</span>
            
        </a>

        {{-- My Articles --}}
        <a href="{{ route('articles.my') }}" 
           class="nav-item {{ request()->routeIs('articles.my') ? 'active' : '' }} hover:bg-white/5">
            <i class="ti ti-files text-teal-400 text-xl"></i>
            <span class="text-gray-300">My Articles</span>
        </a>

        {{-- Browse Research --}}
        <a href="{{ route('articles.index') }}" 
           class="nav-item {{ request()->routeIs('articles.index') || request()->routeIs('articles.show') ? 'active' : '' }} hover:bg-white/5">
            <i class="ti ti-books text-cyan-400 text-xl"></i>
            <span class="text-gray-300">Browse Research</span>
        </a>
    </div>
</div>

        <a href="{{ route('community.index') }}" class="nav-item {{ request()->routeIs('community.*') ? 'active' : '' }}">
            <i class="ti ti-users text-green-400 text-xl"></i>
            <span>Community</span>
        </a>

        <a href="{{ route('converter.index') }}" class="nav-item {{ request()->routeIs('converter.*') ? 'active' : '' }}">
            <i class="ti ti-arrows-exchange text-orange-400 text-xl"></i>
            <span>File Converter</span>
        </a>

        <a href="{{ route('certificates.index') }}" class="nav-item {{ request()->routeIs('certificates.*') ? 'active' : '' }}">
            <i class="ti ti-certificate text-yellow-400 text-xl"></i>
            <span>Certificates</span>
        </a>

        <a href="{{ route('documents.index') }}" class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}">
            <i class="ti ti-file-text text-teal-400 text-xl"></i>
            <span>My Documents</span>
        </a>

        <a href="{{ route('wallet.index') }}" class="nav-item {{ request()->routeIs('wallet.*') ? 'active' : '' }}">
            <i class="ti ti-wallet text-emerald-400 text-xl"></i>
            <span>Wallet</span>
        </a>

        <a href="{{ route('referrals.index') }}" class="nav-item {{ request()->routeIs('referrals.*') ? 'active' : '' }}">
            <i class="ti ti-gift text-pink-400 text-xl"></i>
            <span>Refer & Earn</span>
            @php
                $pendingReferrals = Auth::check() ? App\Models\Referral::where('referrer_id', Auth::id())->where('status', 'pending')->count() : 0;
            @endphp
            @if($pendingReferrals > 0)
                <span class="ml-auto bg-green-500 text-white text-xs px-2 py-0.5 rounded-full flex-shrink-0">{{ $pendingReferrals }}</span>
            @endif
        </a>

        <!-- ========================================== -->
        <!-- AUTHOR & SELLER STUDIO                     -->
        <!-- Uses hasRole (Spatie), no role-column fallback needed -->
        <!-- ========================================== -->
        @if($user->hasRole('author') || $user->hasRole('seller') || $user->hasRole('bookseller'))
            <div class="px-3 mt-4 mb-2">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Author & Seller Studio</p>
            </div>
            
            <a href="{{ route('author.dashboard') }}" 
               class="nav-item {{ request()->routeIs('author.dashboard') ? 'active' : '' }}">
                <i class="ti ti-dashboard text-purple-400 text-xl"></i>
                <span>Studio Dashboard</span>
            </a>
        @endif

        <!-- ========================================== -->
        <!-- ADMIN / SUPER ADMIN / MEDIA TEAM ACCESS    -->
        <!-- Only show the sections the user actually has -->
        <!-- ========================================== -->
        @if($user->isSuperAdmin() || $user->isMediaTeam() || $user->isAdmin())
            <div class="px-3 mt-4 mb-2">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Admin Access</p>
            </div>

            @if($user->isSuperAdmin())
                <a href="{{ route('super-admin.dashboard') }}" class="nav-item {{ request()->routeIs('super-admin.*') ? 'active' : '' }}">
                    <i class="ti ti-crown text-yellow-400 text-xl"></i>
                    <span>Super Dashboard</span>
                </a>
            @endif

            @if($user->isMediaTeam())
                <a href="{{ route('super-admin.media.dashboard') }}" class="nav-item {{ request()->routeIs('super-admin.media.dashboard') ? 'active' : '' }}">
                    <i class="ti ti-palette text-yellow-400 text-xl"></i>
                    <span>Media Dashboard</span>
                </a>
            @endif

            @if($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <i class="ti ti-shield text-purple-400 text-xl"></i>
                    <span>Admin Panel</span>
                    <span class="ml-auto text-[10px] bg-purple-500/20 text-purple-300 px-2 py-0.5 rounded-full flex-shrink-0">Manage</span>
                </a>
            @endif
        @endif

        <!-- ========================================== -->
        <!-- INSTITUTION ADMIN ACCESS                   -->
        <!-- Uses isAnyInstitutionAdmin() so it covers  -->
        <!-- school/college/university/library/etc.     -->
        <!-- ========================================== -->
        @if($user->isAnyInstitutionAdmin())
            <div class="px-3 mt-4 mb-2">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Institution Access</p>
            </div>
            <a href="{{ route('institution.dashboard') }}" class="nav-item {{ request()->routeIs('institution.dashboard') ? 'active' : '' }}">
                <i class="ti ti-building text-blue-400 text-xl"></i>
                <span>Institution Panel</span>
                <span class="ml-auto text-[10px] bg-blue-500/20 text-blue-300 px-2 py-0.5 rounded-full flex-shrink-0">Manage</span>
            </a>
        @endif

        <!-- ========================================== -->
        <!-- LIBRARIAN ACCESS                           -->
        <!-- Hidden when user is a higher-level admin   -->
        <!-- so multi-role users don't get a confusing  -->
        <!-- "Librarian" entry under an institution     -->
        <!-- admin's sidebar.                          -->
        <!-- ========================================== -->
        @if($user->hasRole('librarian') && !$user->isAnyInstitutionAdmin() && !$user->isAdmin() && !$user->isSuperAdmin())
            <div class="px-3 mt-4 mb-2">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Library Management</p>
            </div>
            <a href="{{ route('librarian.dashboard') }}" class="nav-item {{ request()->routeIs('librarian.dashboard') ? 'active' : '' }}">
                <i class="ti ti-library text-blue-400 text-xl"></i>
                <span>Librarian Dashboard</span>
            </a>
        @endif

        <!-- ========================================== -->
        <!-- INSTRUCTOR ACCESS                          -->
        <!-- Hidden when user is a higher-level admin   -->
        <!-- ========================================== -->
        @if($user->hasRole('instructor') && !$user->isAdmin() && !$user->isSuperAdmin())
            <div class="px-3 mt-4 mb-2">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Teaching</p>
            </div>
            <a href="{{ route('instructor.dashboard') }}" class="nav-item {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                <i class="ti ti-school text-green-400 text-xl"></i>
                <span>Instructor Dashboard</span>
            </a>
        @endif

    </nav>

    <!-- Logout Button -->
    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-700 transition-all duration-200">
                <i class="ti ti-logout text-gray-400 text-xl"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>



<style>
    .nav-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.625rem 0.75rem;
        margin: 0.25rem 0.5rem;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
        color: #9ca3af;
        text-decoration: none;
        max-width: 100%;
    }
    .nav-item:hover {
        background-color: #374151;
        color: white;
    }
    .nav-item:hover i {
        color: white !important;
    }
    .nav-item.active {
        background: linear-gradient(135deg, #ed993a, #db4227);
        color: white;
    }
    .nav-item.active i {
        color: white !important;
    }
    .nav-item i {
        width: 1.25rem;
        flex-shrink: 0;
    }
    /* Any label/badge inside a nav item truncates instead of forcing the
       280px-wide sidebar (and, via scroll chaining, the page) wider. */
    .nav-item span:not(.ml-auto) {
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .nav-item span.ml-auto {
        flex-shrink: 0;
    }

    @media (max-width: 1024px) {
        #sidebar {
            left: -280px;
            transform: translateX(-100%);
        }
        #sidebar.open {
            left: 0;
            transform: translateX(0);
        }
    }
</style>