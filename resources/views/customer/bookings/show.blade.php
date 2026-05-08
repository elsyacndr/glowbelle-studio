@extends('layouts.app')

@section('title', 'Booking Details - GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('bookings.index') }}" class="inline-flex items-center text-gray-600 hover:text-pink-500">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
            <a href="{{ route('bookings.invoice', $booking) }}" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition text-sm">
                <i class="fas fa-file-invoice mr-2"></i>Invoice
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="flex justify-between items-start mb-6">
                <h1 class="text-3xl font-bold" style="color: #8B6F62;">Booking Details</h1>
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
                <span class="px-4 py-2 rounded-full font-semibold text-sm" style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="space-y-4">
                    <div>
                        <p class="text-gray-500 text-sm">Service</p>
                        <p class="font-semibold text-lg" style="color: #8B6F62;">{{ $booking->bookingDetails->first()?->service->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Date</p>
                        <p class="font-semibold">{{ $booking->booking_date->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Time</p>
                        <p class="font-semibold">{{ $booking->booking_time }}</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <p class="text-gray-500 text-sm">Therapist</p>
                        <p class="font-semibold">{{ $booking->staff->name ?? 'Not assigned' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Payment Method</p>
                        <p class="font-semibold capitalize">{{ $booking->payment_method }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Total Price</p>
                        <p class="font-bold text-xl" style="color: #D9A5A5;">Rp{{ number_format($booking->estimated_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            @if($booking->notes)
                <div class="mb-6 p-4 rounded-xl bg-gray-50">
                    <p class="text-gray-500 text-sm mb-1">Notes</p>
                    <p class="text-gray-700">{{ $booking->notes }}</p>
                </div>
            @endif

            @if($booking->dp_proof)
                <div class="mb-6">
                    <p class="text-gray-500 text-sm mb-2">Deposit Proof</p>
                    <img src="{{ asset('uploads/' . $booking->dp_proof) }}" alt="Deposit Proof" class="max-w-xs rounded-lg shadow">
                </div>
            @endif

            @if($booking->status === 'pending')
                <div class="border-t pt-6">
                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-6 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition font-semibold"
                            onclick="return confirm('Are you sure you want to cancel this booking?')">
                            <i class="fas fa-times mr-2"></i>Cancel Booking
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
