<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JLIBRARY - Change Your Password</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }
        .gradient-icon {
            background: linear-gradient(135deg, #fb923c, #f97316, #ea580c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: bold;
            text-shadow: 0 0 20px rgba(251, 146, 60, 0.5);
        }
        .glow-input:focus {
            box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.4), 0 0 0 1px rgba(251, 146, 60, 0.6);
            border-color: transparent;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #040547f3, #03023fe1); min-height: 100vh;">

    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="max-w-md w-full">

            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-2xl mb-3 backdrop-blur-sm">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="h-20 w-auto rounded-2xl">
                </div>
                <h1 class="text-3xl font-bold text-white">JLIBRARY</h1>
                <p class="text-purple-200 mt-1">First-time Login</p>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 shadow-2xl border border-white/20">

                <div class="text-center mb-6">
                    <div class="w-16 h-16 mx-auto bg-orange-500/20 rounded-full flex items-center justify-center mb-3">
                        <i class="ti ti-shield-lock text-4xl text-orange-400"></i>
                    </div>
                    <h2 class="text-2xl font-semibold text-white">Change Your Password</h2>
                    <p class="text-purple-200 text-sm mt-2">
                        Welcome, <strong class="text-white">{{ auth()->user()->full_name }}</strong>
                    </p>
                    <p class="text-purple-200/80 text-xs mt-1">
                        You logged in with a temporary password. Please set your own before continuing.
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-500/20 border border-red-400/40 rounded-xl">
                        @foreach($errors->all() as $error)
                            <p class="text-red-200 text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.force.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-white mb-2">New Password</label>
                        <div class="relative">
                            <i class="ti ti-lock absolute left-3 top-1/2 -translate-y-1/2 text-2xl gradient-icon"></i>
                            <input type="password" id="password" name="password" required minlength="8"
                                   class="w-full pl-12 pr-12 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none glow-input"
                                   autocomplete="new-password"
                                   placeholder="At least 8 characters">
                            <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer">
                                <i id="passwordIcon" class="ti ti-eye text-xl gradient-icon"></i>
                            </button>
                        </div>
                        <p class="text-purple-200/70 text-xs mt-1.5">
                            Minimum 8 characters. Choose something you'll remember.
                        </p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-white mb-2">Confirm New Password</label>
                        <div class="relative">
                            <i class="ti ti-lock-check absolute left-3 top-1/2 -translate-y-1/2 text-2xl gradient-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                                   class="w-full pl-12 pr-12 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none glow-input"
                                   autocomplete="new-password"
                                   placeholder="Type it again">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-semibold py-3 px-4 rounded-xl transition duration-200 flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                        <i class="ti ti-device-floppy"></i>
                        Set New Password
                    </button>
                </form>

                <div class="mt-6 p-3 bg-white/5 border border-white/10 rounded-xl">
                    <p class="text-purple-200/80 text-xs leading-relaxed">
                        <i class="ti ti-info-circle text-orange-400"></i>
                        <strong class="text-white">Your login identity:</strong>
                        <code class="text-orange-300 font-mono">{{ auth()->user()->loginIdentity() ?? '—' }}</code><br>
                        Remember this — you'll use it every time you log in.
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full text-sm text-purple-300 hover:text-white transition">
                        <i class="ti ti-logout"></i> Log out instead
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');

        if (togglePassword) {
            togglePassword.addEventListener('click', function () {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                if (type === 'password') {
                    passwordIcon.classList.remove('ti-eye-off');
                    passwordIcon.classList.add('ti-eye');
                } else {
                    passwordIcon.classList.remove('ti-eye');
                    passwordIcon.classList.add('ti-eye-off');
                }
            });
        }
    </script>
</body>
</html>