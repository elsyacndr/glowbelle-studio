@extends('layouts.app')

@section('title', 'Manage Services - Admin GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold" style="color: #8B6F62;">Manage Services</h1>
        <a href="{{ route('admin.services.create') }}" class="px-6 py-2 rounded-lg text-white font-semibold" style="background-color: #D9A5A5;">
            <i class="fas fa-plus mr-2"></i>Add Service
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($services as $service)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                @if($service->image)
                    <img src="{{ asset('uploads/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 flex items-center justify-center" style="background-color: #F8C8DC;">
                        <i class="fas fa-spa text-4xl" style="color: #D9A5A5;"></i>
                    </div>
                @endif
                <div class="p-5">
                    <span class="text-xs font-semibold px-2 py-1 rounded-full mb-2 inline-block" style="background-color: #FFF6E9; color: #8B6F62;">
                        {{ $service->category }}
                    </span>
                    <h3 class="text-lg font-bold mb-1" style="color: #8B6F62;">{{ $service->name }}</h3>
                    <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ $service->description ?? '-' }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="font-bold" style="color: #D9A5A5;">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
                        <span class="text-gray-500 text-sm"><i class="fas fa-clock mr-1"></i>{{ $service->duration }} min</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.services.edit', $service) }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition text-sm font-semibold">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition text-sm font-semibold"
                                onclick="return confirm('Delete this service?')">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-gray-500">
                <i class="fas fa-spa text-5xl mb-4 block text-gray-300"></i>
                No services yet. <a href="{{ route('admin.services.create') }}" class="text-pink-500 hover:underline">Add one now</a>
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $services->links() }}</div>
</div>
@endsection
