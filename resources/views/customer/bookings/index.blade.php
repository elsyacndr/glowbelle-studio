@extends('layouts.app')

@section('title', 'My Bookings - GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold" style="color: #8B6F62;">My Bookings</h1>
            <a href="{{ route('bookings.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> New Booking
            </a>
        </div>

        @if($bookings->count() > 0)
            <div class="space-y-6">
                @foreach($bookings as $booking)
                    @php
                        $isNew = session('new_booking_id') == $booking->id;
                    @endphp
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 {{ $isNew ? 'ring-2 ring-pink-400 ring-offset-2' : '' }}" id="{{ $isNew ? 'new-booking' : '' }}">
                        @if($isNew)
                            <div class="flex items-center gap-2 mb-3 text-sm font-semibold text-pink-600 bg-pink-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-sparkles"></i>
                                <span>New booking successfully created!</span>
                            </div>
                        @endif
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-xl font-bold" style="color: #8B6F62;">
                                        {{ $booking->bookingDetails->first()?->service->name ?? 'Service' }}
                                    </h3>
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
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                                    <div><i class="fas fa-calendar text-pink-400 mr-2"></i>{{ $booking->booking_date->format('d M Y') }}</div>
                                    <div><i class="fas fa-clock text-pink-400 mr-2"></i>{{ $booking->booking_time }}</div>
                                    <div><i class="fas fa-user-tie text-pink-400 mr-2"></i>{{ $booking->staff->name ?? 'Not assigned' }}</div>
                                    <div><i class="fas fa-tag text-pink-400 mr-2"></i>Rp{{ number_format($booking->estimated_price, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('bookings.show', $booking) }}" class="px-4 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                    <i class="fas fa-eye mr-2"></i>View Details
                                </a>
                                @if($booking->status === 'pending')
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition"
                                            onclick="return confirm('Are you sure you want to cancel this booking?')">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $bookings->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <p class="text-xl text-gray-500 mb-6">You have no bookings yet</p>
                <a href="{{ route('bookings.create') }}" class="btn-primary">
                    <i class="fas fa-plus mr-2"></i>Make Your First Booking
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
@if(session('new_booking_id'))
    Swal.fire({
        title: 'Booking Successful! 🎉',
        html: `
            <div class="text-center">
                <p class="text-gray-600 mb-3">Your booking has been created and is awaiting admin verification.</p>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold" style="background:#FEF3C7;color:#92400E;">
                    <i class="fas fa-clock"></i> Pending Verification
                </div>
            </div>
        `,
        icon: 'success',
        confirmButtonText: 'View My Bookings',
        confirmButtonColor: '#D4748F',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6',
        }
    }).then(() => {
        const el = document.getElementById('new-booking');
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
@endif
</script>
@endpush
