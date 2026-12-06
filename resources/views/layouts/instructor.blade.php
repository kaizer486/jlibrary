<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JLIBRARY - @yield('title', 'Instructor Panel')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=3">

    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f3f4f6; min-height: 100vh; }

        #instructor-sidebar {
            transition: transform 0.3s ease;
            transform: translateX(0);
            z-index: 100;
            width: 260px;
        }

        @media (max-width: 1024px) {
            #instructor-sidebar {
                transform: translateX(-100%);
                position: fixed;
                height: 100vh;
                top: 0;
                left: 0;
                overflow-y: auto;
            }
            #instructor-sidebar.open { transform: translateX(0); }
        }

        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 99;
        }
        #sidebar-overlay.active { display: block; }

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
        }
        .nav-item:hover { background-color: #374151; color: white; }
        .nav-item:hover i { color: white !important; }
        .nav-item.active { background: linear-gradient(135deg, #0891b2, #06b6d4); color: white; }
        .nav-item.active i { color: white !important; }

        .nav-section-title {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #6b7280;
            padding: 0.75rem 0.75rem 0.25rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    @php
        $user = auth()->user();
        $institution = $user?->institution;
        $notesCount = $user ? \App\Models\Note::where('instructor_id', $user->id)->count() : 0;
    @endphp

    <div id="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="flex h-screen overflow-hidden">
        <aside id="instructor-sidebar" class="bg-gray-900 text-white flex-shrink-0 overflow-y-auto">

            <div class="p-4 border-b border-gray-800 sticky top-0 bg-gray-900 z-10">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 min-w-0">
                        <i class="ti ti-school text-cyan-400 text-2xl flex-shrink-0"></i>
                        <span class="text-xl font-bold truncate">INSTRUCTOR</span>
                    </div>
                    <button id="close-sidebar-mobile" class="lg:hidden text-gray-400 hover:text-white flex-shrink-0 ml-2">
                        <i class="ti ti-x text-2xl"></i>
                    </button>
                </div>
                <p class="text-xs text-cyan-400 mt-1 truncate">{{ $institution?->name ?? 'Teaching Panel' }}</p>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('instructor.dashboard') }}" class="nav-item {{ request()->routeIs('instructor.dashboard*') ? 'active' : '' }}">
                    <i class="ti ti-dashboard text-cyan-400 text-xl"></i>
                    <span>Dashboard</span>
                </a>

                <div class="nav-section-title">Content</div>

                <a href="{{ route('instructor.notes.index') }}" class="nav-item {{ request()->routeIs('instructor.notes*') ? 'active' : '' }}">
                    <i class="ti ti-file-text text-emerald-400 text-xl"></i>
                    <span>My Notes</span>
                    @if($notesCount > 0)
                        <span class="ml-auto bg-emerald-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $notesCount }}</span>
                    @endif
                </a>

                <a href="{{ route('institution.notes.index') }}" class="nav-item">
                    <i class="ti ti-search text-purple-400 text-xl"></i>
                    <span>Browse All Notes</span>
                </a>

                <hr class="my-3 border-gray-800">

                @if($institution)
                    <a href="{{ route('institution.public.index', $institution->id) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition">
                        <i class="ti ti-arrow-left"></i> <span class="hidden sm:inline">Institution Library</span>
                    </a>
                @endif

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition">
                    <i class="ti ti-home"></i> <span class="hidden sm:inline">Back to Dashboard</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-red-400 hover:bg-red-900/20 transition">
                        <i class="ti ti-logout"></i> <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto bg-gray-50">
            <div class="bg-white shadow-sm sticky top-0 z-20 border-b">
                <div class="px-4 sm:px-6 py-3 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <button id="open-sidebar-mobile" class="lg:hidden text-gray-600 hover:text-cyan-600">
                            <i class="ti ti-menu-2 text-2xl"></i>
                        </button>
                        <h1 class="text-lg sm:text-xl font-semibold text-gray-800 truncate">@yield('title', 'Instructor Dashboard')</h1>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <div class="hidden sm:flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-cyan-500 to-blue-500 flex items-center justify-center flex-shrink-0">
                                <i class="ti ti-school text-white text-sm"></i>
                            </div>
                            <div class="hidden md:block">
                                <p class="text-sm font-medium text-gray-700">{{ $user->full_name ?? 'Instructor' }}</p>
                                <p class="text-xs text-cyan-600 font-semibold">{{ ucfirst($user->position ?? 'Instructor') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-3 sm:p-4 md:p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                        <i class="ti ti-check-circle text-green-500"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2">
                        <i class="ti ti-alert-circle text-red-500"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('instructor-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const openBtn = document.getElementById('open-sidebar-mobile');
            const closeBtn = document.getElementById('close-sidebar-mobile');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('open');
                if (overlay) overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('open');
                if (overlay) overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
            window.closeSidebar = closeSidebar;
            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        });
    </script>

    @stack('scripts')
</body>
</html>