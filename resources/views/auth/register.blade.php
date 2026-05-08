<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - GlowBelle Studio Bali</title>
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
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-lg">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl gradient-pink flex items-center justify-center shadow-lg">
                        <i class="fas fa-spa text-white text-xl"></i>
                    </div>
                    <div class="text-left">
                        <span class="font-display font-bold text-xl text-mocha block leading-none">GlowBelle</span>
                        <span class="text-xs text-rose font-medium tracking-widest uppercase">Studio · Bali</span>
                    </div>
                </a>
            </div>

            <div class="bg-white rounded-3xl shadow-2xl p-8">
                <h2 class="font-display text-2xl font-bold text-mocha mb-1">Create Account</h2>
                <p class="text-gray-500 text-sm mb-7">Join thousands of GlowBelle Studio clients</p>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <p class="flex items-center gap-2"><i class="fas fa-exclamation-circle"></i>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Full Name *</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" name="name" value="{{ old('name') }}" required class="input-field pl-10" placeholder="Your full name">
                            </div>
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Email *</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="email" name="email" value="{{ old('email') }}" required class="input-field pl-10" placeholder="email@example.com">
                            </div>
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Phone Number</label>
                            <div class="relative">
                                <i class="fas fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="tel" name="phone" value="{{ old('phone') }}" class="input-field pl-10" placeholder="+62 812-xxxx-xxxx">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Password *</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="password" name="password" id="password" required minlength="8" class="input-field pl-10" placeholder="Min. 8 characters">
                            </div>
                            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Confirm *</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="password" name="password_confirmation" required class="input-field pl-10" placeholder="Repeat password">
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex items-start gap-3">
                        <input type="checkbox" id="terms" required class="mt-0.5 w-4 h-4 text-rose-400 rounded">
                        <label for="terms" class="text-xs text-gray-500 leading-relaxed">
                            By registering, I agree to the
                            <a href="{{ route('info.terms') }}" class="text-rose font-medium hover:underline">Terms & Conditions</a>
                            and
                            <a href="{{ route('info.privacy') }}" class="text-rose font-medium hover:underline">Privacy Policy</a>
                            of GlowBelle Studio.
                        </label>
                    </div>

                    <button type="submit" class="w-full mt-6 py-3.5 rounded-xl text-white font-semibold text-sm shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all gradient-pink">
                        <i class="fas fa-user-plus mr-2"></i>Create Account
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                    <p class="text-gray-500 text-sm">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-rose font-semibold hover:underline ml-1">Sign in here</a>
                    </p>
                </div>
            </div>

            <p class="text-center text-gray-400 text-xs mt-6">&copy; {{ date('Y') }} GlowBelle Studio Bali. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
