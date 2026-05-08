@extends('layouts.app')

@section('title', 'Edit Staff - Admin GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('admin.staffs.index') }}" class="inline-flex items-center text-gray-600 hover:text-pink-500 mb-6">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-3xl font-bold mb-8" style="color: #8B6F62;">Edit Staff</h1>
            <form action="{{ route('admin.staffs.update', $staff) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Staff Name *</label>
                        <input type="text" name="name" value="{{ old('name', $staff->name) }}" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400 @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Specialization *</label>
                        <input type="text" name="specialist" value="{{ old('specialist', $staff->specialist) }}" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400 @error('specialist') border-red-400 @enderror">
                        @error('specialist')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Photo</label>
                        @if($staff->photo)
                            <div class="mb-3">
                                <img src="{{ asset('uploads/' . $staff->photo) }}" alt="{{ $staff->name }}" class="w-20 h-20 rounded-full object-cover">
                                <p class="text-gray-500 text-sm mt-1">Current photo</p>
                            </div>
                        @endif
                        <input type="file" name="photo" accept="image/*"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                        <p class="text-gray-500 text-sm mt-1">Leave empty to keep current photo</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Working Days *</label>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="working_days[]" value="{{ $day }}"
                                        {{ in_array($day, old('working_days', $staff->working_days ?? [])) ? 'checked' : '' }}
                                        class="w-4 h-4 text-pink-500">
                                    <span class="text-sm">{{ $day }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('working_days')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Start Time *</label>
                            <input type="time" name="working_start" value="{{ old('working_start', $staff->working_start) }}" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">End Time *</label>
                            <input type="time" name="working_end" value="{{ old('working_end', $staff->working_end) }}" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('admin.staffs.index') }}" class="px-8 py-3 rounded-lg bg-gray-200 text-gray-700 font-semibold">Cancel</a>
                    <button type="submit" class="flex-1 px-8 py-3 rounded-lg text-white font-semibold" style="background-color: #D9A5A5;">
                        <i class="fas fa-save mr-2"></i>Update Staff
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
