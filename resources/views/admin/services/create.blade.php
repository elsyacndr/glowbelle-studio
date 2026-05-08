@extends('layouts.app')

@section('title', 'Add Service - Admin GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center text-gray-600 hover:text-pink-500 mb-6">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-3xl font-bold mb-8" style="color: #8B6F62;">Add New Service</h1>
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Service Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400 @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Category *</label>
                        <select name="category" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400 @error('category') border-red-400 @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach(['Nailart', 'Eyelash', 'Nail Extension', 'Lash Lift'] as $cat)
                                <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Price (Rp) *</label>
                            <input type="number" name="price" value="{{ old('price') }}" required min="0"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400 @error('price') border-red-400 @enderror">
                            @error('price')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Duration (minutes) *</label>
                            <input type="number" name="duration" value="{{ old('duration') }}" required min="15"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400 @error('duration') border-red-400 @enderror">
                            @error('duration')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="4"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Service Photo</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                        <p class="text-gray-500 text-sm mt-1">Max 2MB, formats: JPEG, PNG, JPG, GIF</p>
                    </div>
                </div>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('admin.services.index') }}" class="px-8 py-3 rounded-lg bg-gray-200 text-gray-700 font-semibold">Cancel</a>
                    <button type="submit" class="flex-1 px-8 py-3 rounded-lg text-white font-semibold" style="background-color: #D9A5A5;">
                        <i class="fas fa-save mr-2"></i>Save Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
