@extends('layouts.app')

@section('title', 'Booking Calendar - Admin GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 p-8">
    <h1 class="text-4xl font-bold mb-8" style="color: #8B6F62;">Booking Calendar</h1>

    <div class="bg-white rounded-xl shadow-lg p-6">
        @php
            $bookingsByDate = $bookings->groupBy(fn($b) => $b->booking_date->format('Y-m-d'));
            $today = now();
            $year = $today->year;
            $month = $today->month;
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            $firstDay = mktime(0, 0, 0, $month, 1, $year);
            $startDow = date('N', $firstDay);
        @endphp

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold" style="color: #8B6F62;">{{ $today->format('F Y') }}</h2>
        </div>

        <div class="grid grid-cols-7 gap-1 mb-2">
            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                <div class="text-center font-semibold text-gray-500 py-2">{{ $day }}</div>
            @endforeach
        </div>

        <div class="grid grid-cols-7 gap-1">
            @for($i = 1; $i < $startDow; $i++)
                <div class="h-24 rounded-lg bg-gray-50"></div>
            @endfor
            @for($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $dateKey = sprintf('%d-%02d-%02d', $year, $month, $day);
                    $dayBookings = $bookingsByDate[$dateKey] ?? collect();
                    $isToday = $day === (int)$today->format('d');
                @endphp
                <div class="h-24 rounded-lg p-2 border {{ $isToday ? 'border-pink-400 bg-pink-50' : 'border-gray-100 bg-white' }} overflow-hidden">
                    <p class="text-sm font-bold {{ $isToday ? 'text-pink-500' : 'text-gray-700' }} mb-1">{{ $day }}</p>
                    @foreach($dayBookings->take(2) as $booking)
                        <a href="{{ route('admin.bookings.show', $booking) }}"
                            class="block text-xs px-1 py-0.5 rounded mb-0.5 truncate"
                            style="background-color: #F8C8DC; color: #8B6F62;">
                            {{ $booking->user->name }}
                        </a>
                    @endforeach
                    @if($dayBookings->count() > 2)
                        <p class="text-xs text-gray-500">+{{ $dayBookings->count() - 2 }} more</p>
                    @endif
                </div>
            @endfor
        </div>

        <div class="mt-8">
            <h2 class="text-xl font-bold mb-4" style="color: #8B6F62;">All Bookings This Month</h2>
            <div class="space-y-3">
                @forelse($bookings->sortBy('booking_date') as $booking)
                    <div class="flex items-center justify-between p-4 rounded-xl border hover:bg-gray-50">
                        <div class="flex items-center gap-4">
                            <div class="text-center w-12">
                                <p class="text-2xl font-bold" style="color: #D9A5A5;">{{ $booking->booking_date->format('d') }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->booking_date->format('M') }}</p>
                            </div>
                            <div>
                                <p class="font-semibold">{{ $booking->user->name }}</p>
                                <p class="text-gray-500 text-sm">{{ $booking->bookingDetails->first()?->service->name ?? '-' }} • {{ $booking->booking_time }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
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
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="text-blue-600 hover:underline text-sm">View</a>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">No bookings this month</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
