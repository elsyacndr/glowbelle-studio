@extends('layouts.app')

@section('title', 'GlowBelle Studio - Premium Beauty Salon Bali')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center overflow-hidden" style="background: linear-gradient(135deg, #FDF6F0 0%, #F9E0E8 50%, #F2D4DC 100%);">
    <div class="absolute top-20 right-10 w-72 h-72 rounded-full opacity-20" style="background: radial-gradient(circle, #F2A7C3, transparent);"></div>
    <div class="absolute bottom-20 left-10 w-48 h-48 rounded-full opacity-15" style="background: radial-gradient(circle, #D4748F, transparent);"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/70 border border-pink-200 text-rose text-sm font-medium mb-6 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-rose animate-pulse"></span>
                    Premium Beauty Salon · Seminyak, Bali
                </div>
                <h1 class="font-display text-5xl lg:text-6xl font-bold leading-tight mb-6 text-mocha">
                    Look <span class="text-rose">Beautiful</span><br>& Confident
                </h1>
                <p class="text-gray-600 text-lg leading-relaxed mb-8 max-w-lg">
                    Experience premium beauty at GlowBelle Studio. Nail art, eyelash extensions, and exclusive treatments by expert therapists in Bali.
                </p>
                <div class="flex flex-wrap gap-4 mb-10">
                    <a href="{{ auth()->check() && auth()->user()->isCustomer() ? route('bookings.create') : route('login') }}" class="btn-primary text-base px-8 py-3.5">
                        <i class="fas fa-calendar-plus"></i> Book Now
                    </a>
                    <a href="{{ route('services.index') }}" class="btn-secondary text-base px-8 py-3.5">
                        <i class="fas fa-spa"></i> Our Services
                    </a>
                </div>
                <div class="flex flex-wrap gap-6 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-green-500 text-xs"></i>
                        </div>
                        <span>Certified Products</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-star text-blue-500 text-xs"></i>
                        </div>
                        <span>Rating 4.9/5</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                            <i class="fas fa-award text-purple-500 text-xs"></i>
                        </div>
                        <span>Best Salon Bali 2024</span>
                    </div>
                </div>
            </div>

            <div class="order-1 lg:order-2 relative">
                <div class="relative">
                    <div class="w-full aspect-square max-w-lg mx-auto rounded-3xl overflow-hidden shadow-2xl relative"
                         style="background: linear-gradient(135deg, #F2A7C3 0%, #D4748F 40%, #C9A96E 100%);">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-8">
                            <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center mb-4 backdrop-blur-sm">
                                <i class="fas fa-store text-5xl text-white/80"></i>
                            </div>
                            <h3 class="font-display text-2xl font-bold text-center mb-2">GlowBelle Studio</h3>
                            <p class="text-white/80 text-sm text-center">Jl. Kayu Aya No. 28, Seminyak</p>
                            <div class="mt-4 flex items-center gap-1">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-yellow-300 text-sm"></i>
                                @endfor
                                <span class="text-white/80 text-sm ml-2">4.9 (200+ reviews)</span>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 w-16 h-16 rounded-full bg-white/10"></div>
                        <div class="absolute bottom-4 left-4 w-10 h-10 rounded-full bg-white/10"></div>
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white rounded-2xl shadow-xl p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl gradient-pink flex items-center justify-center">
                            <i class="fas fa-users text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-lg leading-none">100+</p>
                            <p class="text-gray-500 text-xs">Happy Clients</p>
                        </div>
                    </div>
                    <div class="absolute -top-4 -right-4 bg-white rounded-2xl shadow-xl p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-400 flex items-center justify-center">
                            <i class="fas fa-spa text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-lg leading-none">{{ $totalServices }}+</p>
                            <p class="text-gray-500 text-xs">Premium Services</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="bg-white border-y border-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 gap-8 text-center">
            <div>
                <p class="font-display text-4xl font-bold text-rose">100+</p>
                <p class="text-gray-500 text-sm mt-1">Loyal Clients</p>
            </div>
            <div class="border-x border-gray-100">
                <p class="font-display text-4xl font-bold text-rose">250+</p>
                <p class="text-gray-500 text-sm mt-1">Total Bookings</p>
            </div>
            <div>
                <p class="font-display text-4xl font-bold text-rose">{{ $totalServices }}+</p>
                <p class="text-gray-500 text-sm mt-1">Services Available</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-rose text-sm font-semibold uppercase tracking-widest">Service Catalogue</span>
            <h2 class="font-display text-4xl font-bold text-mocha mt-2 mb-4">Our Featured Services</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Choose from a wide range of premium beauty services performed by experienced therapists</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($services as $service)
                <div class="bg-white rounded-3xl overflow-hidden shadow-md card-hover group">
                    <div class="relative h-52 overflow-hidden">
                        @if($service->image)
                            <img src="{{ asset('uploads/' . $service->image) }}"
                                 alt="{{ $service->name }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center"
                                 style="background: linear-gradient(135deg, #F9E0E8, #F2A7C3);">
                                @php
                                    $icons = ['Nailart' => 'fa-hand-sparkles', 'Eyelash' => 'fa-eye', 'Nail Extension' => 'fa-gem', 'Lash Lift' => 'fa-magic'];
                                    $icon = $icons[$service->category] ?? 'fa-spa';
                                @endphp
                                <i class="fas {{ $icon }} text-5xl text-white/60 mb-2"></i>
                                <span class="text-white/70 text-sm">{{ $service->category }}</span>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/90 text-rose shadow-sm">
                                {{ $service->category }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-lg font-bold text-mocha mb-2">{{ $service->name }}</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $service->description ?? 'Premium beauty service for you.' }}</p>
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-rose font-bold text-xl">Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                                <p class="text-gray-400 text-xs"><i class="fas fa-clock mr-1"></i>{{ $service->duration }} min</p>
                            </div>
                            <a href="{{ route('services.show', $service) }}" class="btn-primary text-xs px-4 py-2">
                                Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-16 text-gray-400">
                    <i class="fas fa-spa text-5xl mb-4 block opacity-30"></i>
                    <p>No services available yet</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('services.index') }}" class="btn-secondary text-base px-10 py-3.5">
                <i class="fas fa-th-large"></i> View All Services
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="text-rose text-sm font-semibold uppercase tracking-widest">Why Choose Us</span>
                <h2 class="font-display text-4xl font-bold text-mocha mt-2 mb-6">The Best Salon<br>Experience in Bali</h2>
                <div class="space-y-5">
                    @foreach([
                        ['icon' => 'fa-certificate', 'color' => 'from-pink-400 to-rose-400', 'title' => 'Certified Therapists', 'desc' => 'All our therapists are certified with over 3 years of professional experience'],
                        ['icon' => 'fa-leaf', 'color' => 'from-green-400 to-emerald-400', 'title' => 'Premium & Safe Products', 'desc' => 'We use internationally tested products that are safe for all skin types'],
                        ['icon' => 'fa-clock', 'color' => 'from-blue-400 to-indigo-400', 'title' => 'Easy & Fast Booking', 'desc' => 'Online reservations 24/7, instant confirmation, and automatic reminders'],
                        ['icon' => 'fa-map-marker-alt', 'color' => 'from-amber-400 to-orange-400', 'title' => 'Prime Location in Seminyak', 'desc' => 'Easily accessible in the heart of Seminyak with ample parking available'],
                    ] as $item)
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $item['color'] }} flex items-center justify-center flex-shrink-0 shadow-md">
                                <i class="fas {{ $item['icon'] }} text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-1">{{ $item['title'] }}</h4>
                                <p class="text-gray-500 text-sm">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Google Maps -->
            <div class="relative">
                <div class="rounded-3xl overflow-hidden shadow-2xl">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.3!2d115.1634!3d-8.6905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd247b5e5555555%3A0x5555555555555555!2sJl.%20Kayu%20Aya%2C%20Seminyak%2C%20Kuta%2C%20Badung%2C%20Bali!5e0!3m2!1sen!2sid!4v1699999999999!5m2!1sen!2sid"
                        width="100%"
                        height="420"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full">
                    </iframe>
                </div>

                <!-- Location card overlay -->
                <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl p-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl gradient-pink flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-white text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-mocha text-sm">Find Us</p>
                            <p class="text-gray-500 text-xs leading-relaxed">Jl. Kayu Aya No. 28, Seminyak, Kuta, Badung, Bali 80361, Indonesia</p>
                        </div>
                        <a href="https://maps.google.com/?q=Jl.+Kayu+Aya+No.+28+Seminyak+Bali" target="_blank"
                           class="flex-shrink-0 px-3 py-1.5 rounded-xl gradient-pink text-white text-xs font-semibold hover:shadow-md transition-shadow">
                            <i class="fas fa-directions mr-1"></i>Open Maps
                        </a>
                    </div>
                </div>

                <!-- Floating review card -->
                <div class="absolute -top-5 -right-5 bg-white rounded-2xl shadow-xl p-4 max-w-xs hidden lg:block">
                    <div class="flex items-center gap-1 mb-2">
                        @for($i = 0; $i < 5; $i++)
                            <i class="fas fa-star text-yellow-400 text-xs"></i>
                        @endfor
                        <span class="text-gray-500 text-xs ml-1">5.0</span>
                    </div>
                    <p class="text-gray-700 text-xs italic">"Best nail art I've ever had in Bali! Absolutely stunning results."</p>
                    <p class="text-rose text-xs font-semibold mt-2">— Sarah M., Tourist from Australia</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #7C5C52 0%, #D4748F 60%, #F2A7C3 100%);">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 rounded-full bg-white transform -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full bg-white transform translate-x-1/3 translate-y-1/3"></div>
    </div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
        <h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-4">Ready to Glow Up?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-xl mx-auto">
            Schedule your appointment today and experience the GlowBelle Studio difference
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ auth()->check() && auth()->user()->isCustomer() ? route('bookings.create') : route('register') }}"
               class="px-10 py-4 bg-white text-rose font-bold rounded-full shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all text-base">
                <i class="fas fa-calendar-plus mr-2"></i>
                {{ auth()->check() ? 'Book Now' : 'Register & Book' }}
            </a>
            <a href="https://wa.me/6281234567890" target="_blank"
               class="px-10 py-4 bg-white/20 text-white font-bold rounded-full border-2 border-white/40 hover:bg-white/30 transition-all text-base backdrop-blur-sm">
                <i class="fab fa-whatsapp mr-2"></i>Chat on WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
