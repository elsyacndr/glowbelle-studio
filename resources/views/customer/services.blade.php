@extends('layouts.app')

@section('title', 'Service Catalogue - GlowBelle Studio Bali')

@section('content')
<div class="py-16 text-center" style="background: linear-gradient(135deg, #FDF6F0, #F9E0E8);">
    <span class="text-rose text-sm font-semibold uppercase tracking-widest">Full Catalogue</span>
    <h1 class="font-display text-5xl font-bold text-mocha mt-2 mb-4">Our Services</h1>
    <p class="text-gray-500 max-w-xl mx-auto">Find the perfect premium beauty service for you</p>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-wrap gap-3 justify-center mb-12">
        @foreach(['All', 'Nailart', 'Eyelash', 'Nail Extension', 'Lash Lift'] as $cat)
            <button onclick="filterCategory('{{ $cat }}')"
                class="category-btn px-5 py-2 rounded-full text-sm font-medium border-2 transition-all {{ $cat === 'All' ? 'border-rose bg-rose text-white' : 'border-gray-200 text-gray-600 hover:border-rose hover:text-rose' }}"
                data-category="{{ $cat }}">
                {{ $cat }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="services-grid">
        @foreach($services as $service)
            <div class="service-card bg-white rounded-3xl overflow-hidden shadow-md card-hover group" data-category="{{ $service->category }}">
                <div class="relative h-56 overflow-hidden">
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
                            <i class="fas {{ $icon }} text-6xl text-white/50 mb-2"></i>
                            <span class="text-white/70 text-sm font-medium">{{ $service->category }}</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="absolute top-3 left-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/90 text-rose shadow-sm">{{ $service->category }}</span>
                    </div>
                    <div class="absolute top-3 right-3 bg-white/90 rounded-full px-3 py-1 text-xs font-semibold text-gray-700 shadow-sm">
                        <i class="fas fa-clock text-rose mr-1"></i>{{ $service->duration }} min
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-display text-xl font-bold text-mocha mb-2">{{ $service->name }}</h3>
                    <p class="text-gray-500 text-sm mb-5 line-clamp-2 leading-relaxed">
                        {{ $service->description ?? 'Premium beauty service performed by experienced therapists.' }}
                    </p>
                    <div class="flex items-center justify-between">
                        <p class="text-rose font-bold text-2xl">Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                        <a href="{{ route('services.show', $service) }}" class="btn-primary text-sm px-5 py-2.5">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-12 flex justify-center">{{ $services->links() }}</div>
</div>

@push('scripts')
<script>
function filterCategory(cat) {
    document.querySelectorAll('.category-btn').forEach(btn => {
        if (btn.dataset.category === cat) {
            btn.classList.add('border-rose', 'bg-rose', 'text-white');
            btn.classList.remove('border-gray-200', 'text-gray-600');
        } else {
            btn.classList.remove('border-rose', 'bg-rose', 'text-white');
            btn.classList.add('border-gray-200', 'text-gray-600');
        }
    });
    document.querySelectorAll('.service-card').forEach(card => {
        card.style.display = (cat === 'All' || card.dataset.category === cat) ? '' : 'none';
    });
}
</script>
@endpush
@endsection
