<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalReservations = Booking::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalRevenue = Booking::where('status', 'completed')->sum('estimated_price');
        $todayBookings = Booking::whereDate('booking_date', today())->count();
        $pendingReservations = Booking::whereIn('status', ['pending', 'waiting verification'])->count();

        // Get monthly booking chart data (SQLite compatible)
        $monthlyBookings = Booking::selectRaw("strftime('%m', created_at) as month, COUNT(*) as count")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->mapWithKeys(fn($count, $month) => [(int)$month => $count])
            ->toArray();

        // Get popular services
        $popularServices = Service::with(['bookingDetails'])
            ->get()
            ->map(function ($service) {
                $service->booking_count = $service->bookingDetails->count();
                return $service;
            })
            ->sortByDesc('booking_count')
            ->take(5);

        // Get recent bookings
        $recentBookings = Booking::with(['user', 'staff', 'services'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalReservations',
            'totalCustomers',
            'totalRevenue',
            'todayBookings',
            'pendingReservations',
            'monthlyBookings',
            'popularServices',
            'recentBookings'
        ));
    }
}
