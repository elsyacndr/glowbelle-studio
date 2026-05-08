@extends('layouts.app')

@section('title', 'My Profile - GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-cream py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden mb-8 shadow-xl">
            <div class="h-40" style="background: linear-gradient(135deg, #7C5C52 0%, #D4748F 50%, #F2A7C3 100%);"></div>
            <div class="bg-white px-8 pb-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-5 -mt-14 mb-6">
                    <div class="relative flex-shrink-0">
                        @if($user->avatar)
                            <img src="{{ asset('uploads/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-28 h-28 rounded-2xl object-cover border-4 border-white shadow-xl" id="avatar-preview-top">
                        @else
                            <div class="w-28 h-28 rounded-2xl gradient-pink flex items-center justify-center border-4 border-white shadow-xl" id="avatar-initials-top">
                                <span class="text-white font-display font-bold text-4xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <label for="avatar-input" class="absolute -bottom-2 -right-2 w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center cursor-pointer hover:bg-pink-50 transition-colors border border-gray-100">
                            <i class="fas fa-camera text-rose text-xs"></i>
                        </label>
                    </div>
                    <div class="flex-1 pt-4 sm:pt-0">
                        <div class="flex flex-wrap items-center gap-3 mb-1">
                            <h1 class="font-display text-2xl font-bold text-mocha">{{ $user->name }}</h1>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-pink-100 text-rose">Customer</span>
                        </div>
                        <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                        @if($user->phone)
                            <p class="text-gray-500 text-sm"><i class="fas fa-phone text-rose mr-1"></i>{{ $user->phone }}</p>
                        @endif
                    </div>
                    <div class="flex gap-6 text-center">
                        <div>
                            <p class="font-bold text-2xl text-mocha">{{ $totalBookings }}</p>
                            <p class="text-gray-400 text-xs">Total Bookings</p>
                        </div>
                        <div>
                            <p class="font-bold text-2xl text-green-500">{{ $completedBookings }}</p>
                            <p class="text-gray-400 text-xs">Completed</p>
                        </div>
                        <div>
                            <p class="font-bold text-2xl text-amber-500">{{ $pendingBookings }}</p>
                            <p class="text-gray-400 text-xs">Active</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl shadow-md p-8">
                    <h2 class="font-display text-xl font-bold text-mocha mb-6 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl gradient-pink flex items-center justify-center">
                            <i class="fas fa-user-edit text-white text-xs"></i>
                        </div>
                        Edit Profile
                    </h2>
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                        @csrf
                        @method('PUT')
                        {{-- Single hidden file input shared by both camera button and Change Photo button --}}
                        <input type="file" id="avatar-input" name="avatar" accept="image/*" class="hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Profile Photo</label>
                                <div class="flex items-center gap-4">
                                    @if($user->avatar)
                                        <img src="{{ asset('uploads/' . $user->avatar) }}" alt="avatar" class="w-16 h-16 rounded-2xl object-cover" id="avatar-preview-form">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl gradient-pink flex items-center justify-center" id="avatar-initials-form">
                                            <span class="text-white font-bold text-xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                    <label for="avatar-input" class="cursor-pointer px-4 py-2 rounded-xl border-2 border-dashed border-pink-300 text-rose text-sm font-medium hover:bg-pink-50 transition-colors">
                                        <i class="fas fa-upload mr-2"></i>Change Photo
                                    </label>
                                    <span id="avatar-filename" class="text-gray-400 text-xs hidden"></span>
                                </div>
                                @error('avatar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-100 focus:outline-none focus:border-rose transition-colors bg-gray-50 @error('name') border-red-300 @enderror">
                                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Email *</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-100 focus:outline-none focus:border-rose transition-colors bg-gray-50 @error('email') border-red-300 @enderror">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                    placeholder="+62 812-xxxx-xxxx"
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-100 focus:outline-none focus:border-rose transition-colors bg-gray-50">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Address</label>
                                <textarea name="address" rows="3" placeholder="Your full address..."
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-100 focus:outline-none focus:border-rose transition-colors bg-gray-50 resize-none">{{ old('address', $user->address) }}</textarea>
                            </div>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="btn-primary px-8 py-3">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-3xl shadow-md p-8">
                    <h2 class="font-display text-xl font-bold text-mocha mb-6 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-purple-400 to-indigo-400 flex items-center justify-center">
                            <i class="fas fa-lock text-white text-xs"></i>
                        </div>
                        Change Password
                    </h2>
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Current Password</label>
                                <input type="password" name="current_password" required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-100 focus:outline-none focus:border-rose transition-colors bg-gray-50 @error('current_password') border-red-300 @enderror">
                                @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-600 mb-2">New Password</label>
                                    <input type="password" name="password" required minlength="8"
                                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-100 focus:outline-none focus:border-rose transition-colors bg-gray-50">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-600 mb-2">Confirm Password</label>
                                    <input type="password" name="password_confirmation" required
                                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-100 focus:outline-none focus:border-rose transition-colors bg-gray-50">
                                </div>
                            </div>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="px-8 py-3 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 text-white font-semibold text-sm shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all inline-flex items-center gap-2">
                                <i class="fas fa-key"></i> Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-3xl shadow-md p-6">
                    <h3 class="font-semibold text-gray-700 mb-4 text-sm uppercase tracking-wider">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('bookings.create') }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl gradient-pink flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-calendar-plus text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-700 text-sm group-hover:text-rose transition-colors">New Booking</p>
                                <p class="text-gray-400 text-xs">Make a reservation now</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs"></i>
                        </a>
                        <a href="{{ route('bookings.index') }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-400 to-indigo-400 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-history text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-700 text-sm group-hover:text-rose transition-colors">Booking History</p>
                                <p class="text-gray-400 text-xs">View all bookings</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs"></i>
                        </a>
                        <a href="{{ route('services.index') }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-400 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-spa text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-700 text-sm group-hover:text-rose transition-colors">Service Catalogue</p>
                                <p class="text-gray-400 text-xs">Explore our services</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-md p-6">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="font-semibold text-gray-700 text-sm uppercase tracking-wider">Recent Bookings</h3>
                        <a href="{{ route('bookings.index') }}" class="text-rose text-xs font-medium hover:underline">View All</a>
                    </div>
                    @forelse($bookings as $booking)
                        @php
                            $statusMap = [
                                'pending' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'label' => 'Pending'],
                                'waiting verification' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'label' => 'Verifying'],
                                'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'label' => 'Approved'],
                                'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'label' => 'Rejected'],
                                'completed' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'Completed'],
                                'cancelled' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'label' => 'Cancelled'],
                            ];
                            $s = $statusMap[$booking->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'label' => ucfirst($booking->status)];
                        @endphp
                        <a href="{{ route('bookings.show', $booking) }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-gray-50 transition-colors mb-2 group">
                            <div class="w-10 h-10 rounded-xl gradient-pink flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-spa text-white text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-700 text-sm truncate group-hover:text-rose transition-colors">
                                    {{ $booking->bookingDetails->first()?->service->name ?? 'Service' }}
                                </p>
                                <p class="text-gray-400 text-xs">{{ $booking->booking_date->format('d M Y') }}</p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $s['bg'] }} {{ $s['text'] }} flex-shrink-0">{{ $s['label'] }}</span>
                        </a>
                    @empty
                        <div class="text-center py-8">
                            <i class="fas fa-calendar-times text-3xl text-gray-200 mb-3 block"></i>
                            <p class="text-gray-400 text-sm">No bookings yet</p>
                            <a href="{{ route('bookings.create') }}" class="text-rose text-sm font-medium hover:underline mt-1 inline-block">Make your first booking</a>
                        </div>
                    @endforelse
                </div>

                <div class="bg-gradient-to-br from-mocha to-rose rounded-3xl p-6 text-white">
                    <div class="flex items-center gap-3 mb-3">
                        <i class="fas fa-crown text-yellow-300 text-xl"></i>
                        <h3 class="font-semibold text-white">GlowBelle Member</h3>
                    </div>
                    <p class="text-white/80 text-sm mb-1">Member since</p>
                    <p class="font-bold text-lg text-white">{{ $user->created_at->format('d M Y') }}</p>
                    <div class="mt-4 pt-4 border-t border-white/20 text-sm text-white/80">
                        <i class="fas fa-map-marker-alt mr-2 text-yellow-300"></i>Seminyak, Bali
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Single avatar input handler — shared by camera button and Change Photo button
document.getElementById('avatar-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    // Show filename
    const nameEl = document.getElementById('avatar-filename');
    if (nameEl) { nameEl.textContent = file.name; nameEl.classList.remove('hidden'); }

    // Preview image
    const reader = new FileReader();
    reader.onload = function (e) {
        const src = e.target.result;

        // Update top avatar
        const topImg = document.getElementById('avatar-preview-top');
        const topInitials = document.getElementById('avatar-initials-top');
        if (topImg) {
            topImg.src = src;
        } else if (topInitials) {
            const img = document.createElement('img');
            img.src = src;
            img.id = 'avatar-preview-top';
            img.className = 'w-28 h-28 rounded-2xl object-cover border-4 border-white shadow-xl';
            topInitials.replaceWith(img);
        }

        // Update form avatar
        const formImg = document.getElementById('avatar-preview-form');
        const formInitials = document.getElementById('avatar-initials-form');
        if (formImg) {
            formImg.src = src;
        } else if (formInitials) {
            const img = document.createElement('img');
            img.src = src;
            img.id = 'avatar-preview-form';
            img.className = 'w-16 h-16 rounded-2xl object-cover';
            formInitials.replaceWith(img);
        }
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
