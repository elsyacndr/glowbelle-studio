@extends('layouts.app')

@section('title', 'Booking Management - GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold" style="color: #8B6F62;">Booking Management</h1>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Filter by Date</label>
                <input type="date" name="date" value="{{ request('date') }}" class="px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Filter by Status</label>
                <select name="status" class="px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-400">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="waiting verification" {{ request('status') === 'waiting verification' ? 'selected' : '' }}>Waiting Verification</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 rounded-lg text-white font-semibold" style="background-color: #D9A5A5;">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
            <a href="{{ route('admin.bookings.index') }}" class="px-6 py-2 rounded-lg bg-gray-200 text-gray-700 font-semibold">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead style="background-color: #F8C8DC;">
                    <tr>
                        <th class="text-left py-4 px-6 font-semibold">Customer</th>
                        <th class="text-left py-4 px-6 font-semibold">Service</th>
                        <th class="text-left py-4 px-6 font-semibold">Date</th>
                        <th class="text-left py-4 px-6 font-semibold">Time</th>
                        <th class="text-left py-4 px-6 font-semibold">Status</th>
                        <th class="text-left py-4 px-6 font-semibold">Price</th>
                        <th class="text-left py-4 px-6 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-4 px-6">
                                <p class="font-semibold">{{ $booking->user->name }}</p>
                                <p class="text-gray-500 text-sm">{{ $booking->user->email }}</p>
                            </td>
                            <td class="py-4 px-6">{{ $booking->bookingDetails->first()?->service->name ?? '-' }}</td>
                            <td class="py-4 px-6">{{ $booking->booking_date->format('d M Y') }}</td>
                            <td class="py-4 px-6">{{ $booking->booking_time }}</td>
                            <td class="py-4 px-6">
                                @php
                                    $statusColors = [
                                        'pending' => ['bg' => '#FEF3C7', 'text' => '#92400E'],
                                        'waiting verification' => ['bg' => '#DBEAFE', 'text' => '#1E40AF'],
                                        'approved' => ['bg' => '#DCFCE7', 'text' => '#15803D'],
                                        'rejected' => ['bg' => '#FEE2E2', 'text' => '#991B1B'],
                                        'completed' => ['bg' => '#D1FAE5', 'text' => '#065F46'],
                                        'cancelled' => ['bg' => '#F3F4F6', 'text' => '#374151'],
                                    ];
                                    $colors = $statusColors[$booking->status] ?? ['bg' => '#F3F4F6', 'text' => '#374151'];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-6">Rp{{ number_format($booking->estimated_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-6">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-blue-600 hover:underline text-sm font-semibold">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-3 block text-gray-300"></i>
                                No bookings found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6">{{ $bookings->links() }}</div>
    </div>
</div>
@endsection
