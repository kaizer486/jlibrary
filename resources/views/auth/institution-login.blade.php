<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JLIBRARY - Institution Login</title>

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

        .glow-icon {
            filter: drop-shadow(0 0 10px rgba(251, 146, 60, 0.7));
            transition: filter 0.3s ease;
        }

        .glow-input:focus {
            box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.4), 0 0 0 1px rgba(251, 146, 60, 0.6);
            border-color: transparent;
        }

        .identity-input {
            font-family: 'Courier New', monospace;
            letter-spacing: 0.02em;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #040547f3, #03023fe1); min-height: 100vh;">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full">

            <!-- Logo Section -->
            <div class="text-center mb-2">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-2xl mb-2 mt-1 backdrop-blur-sm">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="h-20 w-auto rounded-2xl">
                </div>
                <h1 class="text-3xl font-bold text-white">JLIBRARY</h1>
                <p class="text-purple-200 mt-1">Institution Login</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 shadow-2xl border border-white/20">
                <h2 class="text-2xl font-semibold text-white text-center mb-2">Welcome to Your Institution</h2>
                <p class="text-purple-200 text-sm text-center mb-6">Enter your institution code and name</p>

                <form method="POST" action="{{ route('login.institution') }}">
                    @csrf

                    <!-- Login Identity Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-white mb-2">
                            Institution Code / First / Last
                        </label>
                        <div class="relative">
                            <i class="ti ti-building absolute left-3 top-1/2 -translate-y-1/2 text-2xl gradient-icon glow-icon"></i>
                            <input type="text" name="login_identity" value="{{ old('login_identity') }}" required
                                   class="identity-input w-full pl-12 pr-3 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none glow-input"
                                   placeholder="SJUT/baraka/samwel"
                                   autocomplete="username"
                                   autofocus>
                        </div>
                      
                        @error('login_identity')
                            <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-white mb-2">Password</label>
                        <div class="relative">
                            <i class="ti ti-lock absolute left-3 top-1/2 -translate-y-1/2 text-2xl gradient-icon glow-icon"></i>
                            <input type="password" id="password" name="password" required
                                   class="w-full pl-12 pr-12 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none glow-input"
                                   autocomplete="current-password">
                            <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 transition cursor-pointer">
                                <i id="passwordIcon" class="ti ti-eye text-xl gradient-icon glow-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <a href="{{ route('login') }}" class="text-sm text-purple-300 hover:text-white transition">
                            Use email instead?
                        </a>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-semibold py-3 px-4 rounded-xl transition duration-200 flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                        <i class="ti ti-login"></i>
                        Sign In
                    </button>
                </form>

                <!-- Info Box -->
                <div class="mt-6 p-3 bg-white/5 border border-white/10 rounded-xl">
                    <p class="text-purple-200/80 text-xs leading-relaxed">
                        <i class="ti ti-info-circle text-orange-400"></i>
                        <strong class="text-white">Your login format:</strong>
                        <code class="text-orange-300">CODE/firstname/lastname</code><br>
                        The institution code is printed on your enrollment slip. Both names are lowercase, no spaces.
                    </p>
                </div>
            </div>

            <!-- Back link -->
            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-purple-200 hover:text-white transition text-sm">
                    <i class="ti ti-arrow-left"></i> Back to main login
                </a>
            </div>
        </div>
    </div>

    <!-- Password Toggle Script -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');

        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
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