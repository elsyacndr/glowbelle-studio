@extends('layouts.app')

@section('title', 'Admin Dashboard - GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <h1 class="text-4xl font-bold mb-8" style="color: #8B6F62;">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-gray-600 font-semibold">Total Bookings</h3>
                <i class="fas fa-calendar text-pink-400 text-2xl"></i>
            </div>
            <div class="text-3xl font-bold" style="color: #8B6F62;">{{ $totalReservations }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-gray-600 font-semibold">Total Customers</h3>
                <i class="fas fa-users text-blue-400 text-2xl"></i>
            </div>
            <div class="text-3xl font-bold" style="color: #8B6F62;">{{ $totalCustomers }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-gray-600 font-semibold">Total Revenue</h3>
                <i class="fas fa-money-bill-wave text-green-400 text-2xl"></i>
            </div>
            <div class="text-3xl font-bold" style="color: #8B6F62;">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-gray-600 font-semibold">Pending</h3>
                <i class="fas fa-hourglass-half text-yellow-400 text-2xl"></i>
            </div>
            <div class="text-3xl font-bold" style="color: #8B6F62;">{{ $pendingReservations }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-6" style="color: #8B6F62;">Recent Bookings</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2" style="border-color: #D9A5A5;">
                        <th class="text-left py-3 px-4 font-semibold">Customer</th>
                        <th class="text-left py-3 px-4 font-semibold">Service</th>
                        <th class="text-left py-3 px-4 font-semibold">Date</th>
                        <th class="text-left py-3 px-4 font-semibold">Status</th>
                        <th class="text-left py-3 px-4 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $booking->user->name }}</td>
                            <td class="py-3 px-4">{{ $booking->bookingDetails->first()?->service->name ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $booking->booking_date->format('d M Y') }}</td>
                            <td class="py-3 px-4">
                                @php
                                    $statusColors = [
                                        'pending' => ['bg' => '#FEF3C7', 'text' => '#92400E'],
                                        'approved' => ['bg' => '#DCFCE7', 'text' => '#15803D'],
                                        'rejected' => ['bg' => '#FEE2E2', 'text' => '#991B1B'],
                                    ];
                                    $colors = $statusColors[$booking->status] ?? ['bg' => '#F3F4F6', 'text' => '#374151'];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-blue-600 hover:underline text-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            <a href="{{ route('admin.bookings.index') }}" class="text-blue-600 hover:underline font-semibold">View All Bookings →</a>
        </div>
    </div>
</div>
@endsection
