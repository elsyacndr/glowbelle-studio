@extends('layouts.app')

@section('title', 'Booking Details - Admin GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center text-gray-600 hover:text-pink-500 mb-6">
            <i class="fas fa-arrow-left mr-2"></i> Back to Bookings
        </a>

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="flex justify-between items-start mb-8">
                <h1 class="text-3xl font-bold" style="color: #8B6F62;">Booking #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</h1>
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
                <span class="px-4 py-2 rounded-full font-semibold" style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div class="p-6 rounded-xl" style="background-color: #FFF6E9;">
                    <h2 class="text-lg font-bold mb-4" style="color: #8B6F62;"><i class="fas fa-user mr-2"></i>Customer Info</h2>
                    <p class="font-semibold text-lg">{{ $booking->user->name }}</p>
                    <p class="text-gray-600">{{ $booking->user->email }}</p>
                    <p class="text-gray-600">{{ $booking->user->phone ?? '-' }}</p>
                </div>
                <div class="p-6 rounded-xl" style="background-color: #FFF6E9;">
                    <h2 class="text-lg font-bold mb-4" style="color: #8B6F62;"><i class="fas fa-calendar mr-2"></i>Booking Info</h2>
                    <div class="space-y-2">
                        <div class="flex justify-between"><span class="text-gray-500">Date</span><span class="font-semibold">{{ $booking->booking_date->format('d M Y') }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Time</span><span class="font-semibold">{{ $booking->booking_time }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Therapist</span><span class="font-semibold">{{ $booking->staff->name ?? 'Not assigned' }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Payment</span><span class="font-semibold capitalize">{{ $booking->payment_method }}</span></div>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h2 class="text-lg font-bold mb-4" style="color: #8B6F62;"><i class="fas fa-spa mr-2"></i>Services</h2>
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2" style="border-color: #D9A5A5;">
                            <th class="text-left py-2 px-4">Service</th>
                            <th class="text-right py-2 px-4">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($booking->bookingDetails as $detail)
                            <tr class="border-b">
                                <td class="py-3 px-4">{{ $detail->service->name ?? '-' }}</td>
                                <td class="py-3 px-4 text-right">Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="py-3 px-4 font-bold text-right" style="color: #8B6F62;">Total</td>
                            <td class="py-3 px-4 font-bold text-right text-xl" style="color: #D9A5A5;">
                                Rp{{ number_format($booking->estimated_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($booking->notes)
                <div class="mb-8 p-4 rounded-xl bg-gray-50">
                    <p class="text-gray-500 text-sm mb-1">Notes</p>
                    <p>{{ $booking->notes }}</p>
                </div>
            @endif

            @if($booking->dp_proof)
                <div class="mb-8">
                    <p class="text-gray-500 text-sm mb-2">Deposit Proof</p>
                    <img src="{{ asset('uploads/' . $booking->dp_proof) }}" alt="Deposit Proof" class="max-w-xs rounded-lg shadow">
                </div>
            @endif

            <div class="border-t pt-6">
                <h2 class="text-lg font-bold mb-4" style="color: #8B6F62;">Admin Actions</h2>
                <div class="flex flex-wrap gap-3">
                    @if($booking->status === 'pending' || $booking->status === 'waiting verification')
                        <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-6 py-2 rounded-lg bg-green-500 text-white font-semibold hover:bg-green-600 transition">
                                <i class="fas fa-check mr-2"></i>Approve
                            </button>
                        </form>
                        <button onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                            class="px-6 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600 transition">
                            <i class="fas fa-times mr-2"></i>Reject
                        </button>
                    @endif
                    @if($booking->status === 'approved')
                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="px-6 py-2 rounded-lg bg-blue-500 text-white font-semibold hover:bg-blue-600 transition">
                                <i class="fas fa-check-double mr-2"></i>Mark as Completed
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="inline flex items-center gap-2">
                        @csrf
                        <select name="status" class="px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-400">
                            <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="waiting verification" {{ $booking->status === 'waiting verification' ? 'selected' : '' }}>Waiting Verification</option>
                            <option value="approved" {{ $booking->status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $booking->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-lg text-white font-semibold" style="background-color: #D9A5A5;">
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4" style="color: #8B6F62;">Reject Booking</h3>
        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-600 mb-2">Reason for Rejection *</label>
                <textarea name="reason" rows="4" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400"
                    placeholder="Write the reason for rejection..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600 transition flex-1">Reject Booking</button>
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                    class="px-6 py-2 rounded-lg bg-gray-200 text-gray-700 font-semibold">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
