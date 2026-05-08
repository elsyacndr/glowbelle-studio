<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - GlowBelle Studio Bali</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        .gradient-pink { background: linear-gradient(135deg, #F2A7C3 0%, #D4748F 100%); }
        .text-rose { color: #D4748F; }
        .text-mocha { color: #7C5C52; }
        .input-field { width: 100%; padding: 0.75rem 1rem; border-radius: 0.75rem; border: 2px solid #F3F4F6; background: #F9FAFB; font-size: 0.875rem; transition: all 0.2s; outline: none; }
        .input-field:focus { border-color: #D4748F; background: white; }
    </style>
</head>
<body style="background: linear-gradient(135deg, #FDF6F0 0%, #F9E0E8 50%, #F2D4DC 100%); min-height: 100vh;">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden" style="background: linear-gradient(135deg, #7C5C52 0%, #D4748F 60%, #F2A7C3 100%);">
            <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-12">
                <div class="w-20 h-20 rounded-2xl bg-white/20 flex items-center justify-center mb-6 backdrop-blur-sm">
                    <i class="fas fa-spa text-4xl text-white"></i>
                </div>
                <h1 class="font-display text-4xl font-bold text-center mb-4">GlowBelle Studio</h1>
                <p class="text-white/80 text-center text-lg mb-2">Premium Beauty Salon</p>
                <p class="text-white/60 text-center text-sm">Seminyak, Bali, Indonesia</p>
                <div class="mt-10 space-y-4 w-full max-w-xs">
                    @foreach(['Premium Nail Art', 'Eyelash Extensions', 'Lash Lift & Tint', 'Nail Extension'] as $svc)
                        <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 backdrop-blur-sm">
                            <i class="fas fa-check-circle text-yellow-300"></i>
                            <span class="text-white text-sm">{{ $svc }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="absolute top-10 right-10 w-32 h-32 rounded-full bg-white/10"></div>
            <div class="absolute bottom-10 left-10 w-20 h-20 rounded-full bg-white/10"></div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <div class="lg:hidden text-center mb-8">
                    <div class="w-16 h-16 rounded-2xl gradient-pink flex items-center justify-center mx-auto mb-3 shadow-lg">
                        <i class="fas fa-spa text-white text-2xl"></i>
                    </div>
                    <h1 class="font-display text-2xl font-bold text-mocha">GlowBelle Studio</h1>
                    <p class="text-gray-500 text-sm">Seminyak, Bali</p>
                </div>

                <div class="bg-white rounded-3xl shadow-2xl p-8">
                    <h2 class="font-display text-2xl font-bold text-mocha mb-1">Welcome Back</h2>
                    <p class="text-gray-500 text-sm mb-7">Sign in to your GlowBelle account</p>

                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <p class="flex items-center gap-2"><i class="fas fa-exclamation-circle"></i>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Email</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="email" name="email" value="{{ old('email') }}" required class="input-field pl-10" placeholder="email@example.com">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="password" name="password" id="password" required class="input-field pl-10 pr-10" placeholder="••••••••">
                                    <button type="button" onclick="togglePwd()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-rose-400">
                                        <i class="fas fa-eye text-sm" id="eye-icon"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="w-full mt-6 py-3.5 rounded-xl text-white font-semibold text-sm shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all gradient-pink">
                            <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                        </button>
                    </form>

                    <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                        <p class="text-gray-500 text-sm">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="text-rose font-semibold hover:underline ml-1">Register Free</a>
                        </p>
                    </div>

                <p class="text-center text-gray-400 text-xs mt-6">&copy; {{ date('Y') }} GlowBelle Studio Bali. All rights reserved.</p>
            </div>
        </div>
    </div>
    <script>
        function togglePwd() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') { input.type = 'text'; icon.classList.replace('fa-eye', 'fa-eye-slash'); }
            else { input.type = 'password'; icon.classList.replace('fa-eye-slash', 'fa-eye'); }
        }
    </script>
</body>
</html>
