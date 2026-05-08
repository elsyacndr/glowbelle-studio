@extends('layouts.app')

@section('title', $service->name . ' - GlowBelle Studio Bali')

@section('content')
<div class="min-h-screen bg-cream py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-rose transition-colors mb-8 text-sm font-medium">
            <i class="fas fa-arrow-left"></i> Back to Catalogue
        </a>

        <div class="bg-white rounded-3xl overflow-hidden shadow-xl">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="relative h-80 lg:h-auto min-h-80">
                    @if($service->image)
                        <img src="{{ asset('uploads/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center min-h-80"
                             style="background: linear-gradient(135deg, #F9E0E8, #F2A7C3);">
                            @php
                                $icons = ['Nailart' => 'fa-hand-sparkles', 'Eyelash' => 'fa-eye', 'Nail Extension' => 'fa-gem', 'Lash Lift' => 'fa-magic'];
                                $icon = $icons[$service->category] ?? 'fa-spa';
                            @endphp
                            <i class="fas {{ $icon }} text-8xl text-white/50 mb-4"></i>
                            <span class="text-white/70 font-medium">{{ $service->category }}</span>
                        </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="px-4 py-1.5 rounded-full text-sm font-semibold bg-white/90 text-rose shadow-md">{{ $service->category }}</span>
                    </div>
                </div>

                <div class="p-8 lg:p-10 flex flex-col justify-between">
                    <div>
                        <h1 class="font-display text-3xl font-bold text-mocha mb-4">{{ $service->name }}</h1>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="p-4 rounded-2xl bg-cream text-center">
                                <p class="text-gray-400 text-xs mb-1 uppercase tracking-wider">Price</p>
                                <p class="font-bold text-rose text-2xl">Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-cream text-center">
                                <p class="text-gray-400 text-xs mb-1 uppercase tracking-wider">Duration</p>
                                <p class="font-bold text-mocha text-2xl">{{ $service->duration }}<span class="text-sm font-normal text-gray-500"> min</span></p>
                            </div>
                        </div>
                        @if($service->description)
                            <div class="mb-6">
                                <h3 class="font-semibold text-gray-700 mb-2 text-sm uppercase tracking-wider">Description</h3>
                                <p class="text-gray-600 leading-relaxed">{{ $service->description }}</p>
                            </div>
                        @endif
                        <div class="space-y-2 mb-8">
                            @foreach(['Performed by certified therapists', 'Premium & safe products', 'Long-lasting results', 'Satisfaction guaranteed'] as $feat)
                                <div class="flex items-center gap-3 text-sm text-gray-600">
                                    <div class="w-5 h-5 rounded-full gradient-pink flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-check text-white text-xs"></i>
                                    </div>
                                    {{ $feat }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @auth
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('bookings.create') }}" class="btn-primary justify-center text-base py-4 w-full">
                                <i class="fas fa-calendar-plus"></i> Book This Service
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary justify-center text-base py-4 w-full">
                            <i class="fas fa-sign-in-alt"></i> Sign In to Book
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
