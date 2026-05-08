<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'staff', 'services', 'payments']);

        // Filter by date
        if ($request->has('date') && $request->date) {
            $query->whereDate('booking_date', $request->date);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'staff', 'services', 'payments']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Booking berhasil disetujui');
    }

    public function reject(Booking $booking, Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $booking->update([
            'status' => 'rejected',
            'notes' => ($booking->notes ?? '') . "\n[REJECTED] " . $request->reason,
        ]);

        return redirect()->back()->with('success', 'Booking berhasil ditolak');
    }

    public function updateStatus(Booking $booking, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,waiting verification,approved,rejected,completed,cancelled',
        ]);

        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status booking berhasil diperbarui');
    }

    public function calendar()
    {
        $bookings = Booking::all();
        return view('admin.bookings.calendar', compact('bookings'));
    }
}
