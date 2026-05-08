@extends('layouts.app')

@section('title', 'Manage Staff - Admin GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold" style="color: #8B6F62;">Manage Staff</h1>
        <a href="{{ route('admin.staffs.create') }}" class="px-6 py-2 rounded-lg text-white font-semibold" style="background-color: #D9A5A5;">
            <i class="fas fa-plus mr-2"></i>Add Staff
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($staffs as $staff)
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center gap-4 mb-4">
                    @if($staff->photo)
                        <img src="{{ asset('uploads/' . $staff->photo) }}" alt="{{ $staff->name }}" class="w-16 h-16 rounded-full object-cover">
                    @else
                        <div class="w-16 h-16 rounded-full flex items-center justify-center" style="background-color: #F8C8DC;">
                            <i class="fas fa-user text-2xl" style="color: #D9A5A5;"></i>
                        </div>
                    @endif
                    <div>
                        <h3 class="text-lg font-bold" style="color: #8B6F62;">{{ $staff->name }}</h3>
                        <p class="text-gray-500 text-sm">{{ $staff->specialist }}</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock text-pink-400 w-4"></i>
                        <span>{{ $staff->working_start }} - {{ $staff->working_end }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-calendar text-pink-400 w-4"></i>
                        <span>{{ implode(', ', $staff->working_days ?? []) }}</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.staffs.edit', $staff) }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition text-sm font-semibold">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <form action="{{ route('admin.staffs.destroy', $staff) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition text-sm font-semibold"
                            onclick="return confirm('Delete this staff member?')">
                            <i class="fas fa-trash mr-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-gray-500">
                <i class="fas fa-users text-5xl mb-4 block text-gray-300"></i>
                No staff yet. <a href="{{ route('admin.staffs.create') }}" class="text-pink-500 hover:underline">Add one now</a>
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $staffs->links() }}</div>
</div>
@endsection
