<aside class="fixed left-0 top-16 w-64 h-[calc(100vh-4rem)] bg-gray-900 text-white overflow-y-auto flex flex-col z-40">
    <div class="p-5 flex-1">
        <div class="flex items-center gap-3 mb-8 p-3 rounded-xl bg-white/5">
            <div class="w-10 h-10 rounded-xl gradient-pink flex items-center justify-center flex-shrink-0">
                <i class="fas fa-crown text-white text-sm"></i>
            </div>
            <div class="min-w-0">
                <p class="text-white font-semibold text-sm truncate">{{ auth()->user()->name }}</p>
                <p class="text-gray-400 text-xs">Administrator</p>
            </div>
        </div>

        <nav class="space-y-1">
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-3 mb-2">Main Menu</p>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-pink-500 to-rose-400 text-white shadow-lg' : 'text-gray-400 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-chart-pie w-4 text-center"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.bookings.*') ? 'bg-gradient-to-r from-pink-500 to-rose-400 text-white shadow-lg' : 'text-gray-400 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-calendar-check w-4 text-center"></i>
                <span>Booking Management</span>
            </a>

            <a href="{{ route('admin.bookings.calendar') }}" class="flex items-center gap-3 px-3 py-2.5 ml-4 rounded-xl text-sm font-medium transition-all {{ request()->is('admin/bookings/calendar') ? 'bg-white/10 text-white' : 'text-gray-500 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-calendar-alt w-4 text-center"></i>
                <span>Calendar</span>
            </a>

            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-3 mb-2 mt-5">Manage Data</p>

            <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.services.*') ? 'bg-gradient-to-r from-pink-500 to-rose-400 text-white shadow-lg' : 'text-gray-400 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-spa w-4 text-center"></i>
                <span>Manage Services</span>
            </a>

            <a href="{{ route('admin.staffs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.staffs.*') ? 'bg-gradient-to-r from-pink-500 to-rose-400 text-white shadow-lg' : 'text-gray-400 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-users w-4 text-center"></i>
                <span>Manage Staff</span>
            </a>
        </nav>
    </div>

    <div class="p-5 border-t border-white/10">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-400 hover:bg-white/10 hover:text-white transition-all mb-1">
            <i class="fas fa-globe w-4 text-center"></i>
            <span>View Website</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all">
                <i class="fas fa-sign-out-alt w-4 text-center"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>
