<nav class="fixed top-0 left-0 right-0 z-50 glass border-b border-white/20 shadow-sm" style="background: rgba(255,255,255,0.92); backdrop-filter: blur(20px);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl gradient-pink flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow">
                    <i class="fas fa-spa text-white text-sm"></i>
                </div>
                <div class="leading-tight">
                    <span class="font-display font-bold text-lg text-mocha block leading-none">GlowBelle</span>
                    <span class="text-xs text-rose font-medium tracking-widest uppercase">Studio · Bali</span>
                </div>
            </a>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('home') ? 'bg-pink-50 text-rose' : 'text-gray-600 hover:text-rose hover:bg-pink-50' }}">
                    Home
                </a>
                <a href="{{ route('services.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('services.*') ? 'bg-pink-50 text-rose' : 'text-gray-600 hover:text-rose hover:bg-pink-50' }}">
                    Services
                </a>
                <a href="{{ route('info.about') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('info.*') ? 'bg-pink-50 text-rose' : 'text-gray-600 hover:text-rose hover:bg-pink-50' }}">
                    About
                </a>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('bookings.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('bookings.*') ? 'bg-pink-50 text-rose' : 'text-gray-600 hover:text-rose hover:bg-pink-50' }}">
                            My Bookings
                        </a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-rose hover:bg-pink-50 transition-all">
                            Dashboard
                        </a>
                    @endif
                @endauth
            </div>

            <!-- User Menu -->
            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('bookings.create') }}" class="btn-primary hidden md:inline-flex">
                            <i class="fas fa-calendar-plus text-xs"></i> Book Now
                        </a>
                    @endif
                    <div class="relative group">
                        <button class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full border border-gray-200 hover:border-pink-300 transition-all bg-white shadow-sm">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('uploads/' . auth()->user()->avatar) }}" alt="avatar" class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 rounded-full gradient-pink flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <span class="text-sm font-medium text-gray-700 max-w-24 truncate">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 overflow-hidden">
                            <div class="px-4 py-3 border-b border-gray-50">
                                <p class="text-xs text-gray-500">Signed in as</p>
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                                <span class="text-xs px-2 py-0.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-pink-100 text-rose' }}">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </div>
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-pink-50 hover:text-rose transition-colors">
                                    <i class="fas fa-user-circle w-4 text-center"></i> My Profile
                                </a>
                                <a href="{{ route('bookings.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-pink-50 hover:text-rose transition-colors">
                                    <i class="fas fa-calendar w-4 text-center"></i> My Bookings
                                </a>
                            @endif
                            <div class="border-t border-gray-50">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition-colors">
                                        <i class="fas fa-sign-out-alt w-4 text-center"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-rose transition-colors px-3 py-2">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-primary">Register Free</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
