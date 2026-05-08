@extends('layouts.app')

@section('title', 'About Us - GlowBelle Studio Bali')

@section('content')
<!-- Header -->
<div class="py-20 text-center relative overflow-hidden" style="background: linear-gradient(135deg, #FDF6F0, #F9E0E8);">
    <div class="absolute top-0 right-0 w-64 h-64 rounded-full opacity-20" style="background: radial-gradient(circle, #F2A7C3, transparent);"></div>
    <div class="relative max-w-3xl mx-auto px-4">
        <span class="text-rose text-sm font-semibold uppercase tracking-widest">Our Story</span>
        <h1 class="font-display text-5xl font-bold text-mocha mt-2 mb-4">About GlowBelle Studio</h1>
        <p class="text-gray-500 text-lg">Where beauty meets artistry in the heart of Seminyak, Bali</p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <!-- Story Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-20">
        <div>
            <span class="text-rose text-sm font-semibold uppercase tracking-widest">Who We Are</span>
            <h2 class="font-display text-3xl font-bold text-mocha mt-2 mb-5">Born from a Passion for Beauty</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                GlowBelle Studio was founded in 2019 with a simple mission: to provide world-class beauty treatments in a warm, welcoming environment. Located in the vibrant heart of Seminyak, Bali, we have grown to become one of the island's most trusted beauty destinations.
            </p>
            <p class="text-gray-600 leading-relaxed mb-4">
                Our team of certified therapists brings years of expertise and a genuine love for their craft. We believe that every client deserves to feel beautiful, confident, and pampered — whether you're a local resident or a visitor exploring the magic of Bali.
            </p>
            <p class="text-gray-600 leading-relaxed">
                From intricate nail art designs to flawless eyelash extensions, every service we offer is performed with precision, care, and the highest quality products available.
            </p>
        </div>
        <div class="rounded-3xl overflow-hidden shadow-2xl aspect-square" style="background: linear-gradient(135deg, #F2A7C3 0%, #D4748F 50%, #7C5C52 100%);">
            <div class="w-full h-full flex flex-col items-center justify-center text-white p-10">
                <i class="fas fa-spa text-7xl mb-6 opacity-80"></i>
                <h3 class="font-display text-2xl font-bold text-center mb-2">Est. 2019</h3>
                <p class="text-white/70 text-center">Seminyak, Bali</p>
                <div class="mt-6 grid grid-cols-2 gap-4 w-full max-w-xs text-center">
                    <div class="bg-white/10 rounded-xl p-3">
                        <p class="font-bold text-2xl">500+</p>
                        <p class="text-white/70 text-xs">Happy Clients</p>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3">
                        <p class="font-bold text-2xl">4.9★</p>
                        <p class="text-white/70 text-xs">Average Rating</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Values -->
    <div class="mb-20">
        <div class="text-center mb-12">
            <span class="text-rose text-sm font-semibold uppercase tracking-widest">Our Values</span>
            <h2 class="font-display text-3xl font-bold text-mocha mt-2">What We Stand For</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['icon' => 'fa-heart', 'color' => 'from-pink-400 to-rose-400', 'title' => 'Passion', 'desc' => 'We pour our hearts into every treatment, ensuring each client leaves feeling their absolute best.'],
                ['icon' => 'fa-gem', 'color' => 'from-purple-400 to-indigo-400', 'title' => 'Excellence', 'desc' => 'We use only premium, internationally certified products and continuously train our team.'],
                ['icon' => 'fa-leaf', 'color' => 'from-green-400 to-emerald-400', 'title' => 'Safety', 'desc' => 'Client safety is our top priority. All products are hypoallergenic and dermatologist-tested.'],
            ] as $v)
                <div class="bg-white rounded-3xl shadow-md p-8 text-center card-hover">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br {{ $v['color'] }} flex items-center justify-center mx-auto mb-5 shadow-lg">
                        <i class="fas {{ $v['icon'] }} text-white text-2xl"></i>
                    </div>
                    <h3 class="font-display text-xl font-bold text-mocha mb-3">{{ $v['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $v['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Location & Map -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <div class="p-10 flex flex-col justify-center">
                <span class="text-rose text-sm font-semibold uppercase tracking-widest mb-3 block">Find Us</span>
                <h2 class="font-display text-3xl font-bold text-mocha mb-6">Visit Our Studio</h2>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl gradient-pink flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Address</p>
                            <p class="text-gray-500 text-sm">Jl. Kayu Aya No. 28, Seminyak, Kuta, Badung, Bali 80361, Indonesia</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 to-emerald-400 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Opening Hours</p>
                            <p class="text-gray-500 text-sm">Daily: 09:00 – 20:00 WITA</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-400 to-indigo-400 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Phone / WhatsApp</p>
                            <p class="text-gray-500 text-sm">+62 812-3456-7890</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-400 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Email</p>
                            <p class="text-gray-500 text-sm">hello@glowbelle.id</p>
                        </div>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Jl.+Kayu+Aya+No.+28+Seminyak+Bali" target="_blank"
                   class="btn-primary mt-8 w-fit">
                    <i class="fas fa-directions"></i> Open in Google Maps
                </a>
            </div>
            <div class="h-96 lg:h-auto">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.3!2d115.1634!3d-8.6905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd247b5e5555555%3A0x5555555555555555!2sJl.%20Kayu%20Aya%2C%20Seminyak%2C%20Kuta%2C%20Badung%2C%20Bali!5e0!3m2!1sen!2sid!4v1699999999999!5m2!1sen!2sid"
                    width="100%" height="100%" style="border:0; min-height: 350px;"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>
@endsection
