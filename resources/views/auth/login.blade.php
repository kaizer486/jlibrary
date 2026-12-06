<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JLIBRARY - Login</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Light Orange Gradient for Email & Lock Icons */
        .gradient-icon {
            background: linear-gradient(135deg, #fb923c, #f97316, #ea580c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: bold;
            text-shadow: 0 0 20px rgba(251, 146, 60, 0.5);
        }
        
        /* Glowing Effect */
        .glow-icon {
            filter: drop-shadow(0 0 10px rgba(251, 146, 60, 0.7));
            transition: filter 0.3s ease;
        }
        
        .glow-icon:hover {
            filter: drop-shadow(0 0 18px rgba(251, 146, 60, 1));
        }
        
        /* Light Orange Gradient for Eye Icon */
        .eye-gradient {
            background: linear-gradient(135deg, #fbbf24, #f59e0b, #ea580c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: bold;
        }
        
        .glow-eye {
            filter: drop-shadow(0 0 10px rgba(251, 146, 60, 0.7));
            transition: filter 0.3s ease;
        }
        
        .glow-eye:hover {
            filter: drop-shadow(0 0 18px rgba(251, 146, 60, 1));
        }
        
        /* Input focus glow - matching orange */
        .glow-input:focus {
            box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.4), 0 0 0 1px rgba(251, 146, 60, 0.6);
            border-color: transparent;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #040547f3, #03023fe1); min-height: 100vh;"></body>

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full">
            <!-- Logo Section -->
            <div class="text-center mb-2">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-2xl mb-2 mt-1 backdrop-blur-sm">
                 <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="h-20 w-auto rounded-2xl">
                </div>
                <h1 class="text-3xl font-bold text-white">JLIBRARY</h1>
                <p class="text-purple-200 mt-1">Learn. Share. Grow Together.</p>
            </div>
            
            <!-- Login Card -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 shadow-2xl border border-white/20">
                <h2 class="text-2xl font-semibold text-white text-center mb-6">Welcome Back</h2>
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- Email Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-white mb-2">Email Address</label>
                        <div class="relative">
                            <i class="ti ti-mail absolute left-3 top-1/2 -translate-y-1/2 text-2xl gradient-icon glow-icon"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full pl-12 pr-3 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none glow-input"
                                   autocomplete="email">
                        </div>
                        @error('email')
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
                                <i id="passwordIcon" class="ti ti-eye text-xl eye-gradient glow-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex items-center justify-between mb-6">
                    
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-purple-300 hover:text-white transition">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-semibold py-3 px-4 rounded-xl transition duration-200 flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                        <i class="ti ti-login"></i>
                        Sign In
                    </button>
                </form>
                
                               <!-- Institution Login -->
                <div class="text-center my-6">
                    <span class="text-purple-200 text-sm">Institution Login</span>
                </div>

                <a href="{{ route('login.institution') }}"
                   class="flex items-center justify-center gap-3 px-5 py-3 bg-white/10 border-2 border-orange-400/40 hover:border-orange-400 hover:bg-orange-500/10 rounded-xl transition group w-full">
                    <i class="ti ti-building-community text-2xl text-orange-400"></i>
                    <div class="text-left">
                        <p class="text-sm font-semibold text-white leading-tight">Institution Login</p>
                        <p class="text-xs text-purple-200 leading-tight mt-0.5"></p>
                    </div>
                    <i class="ti ti-arrow-right text-orange-400 ml-auto group-hover:translate-x-1 transition"></i>
                </a>
               
            </div>
            
            <!-- Sign Up Link -->
            <div class="text-center mt-6">
                <p class="text-purple-200">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-white font-semibold hover:underline">Sign up now</a>
                </p>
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