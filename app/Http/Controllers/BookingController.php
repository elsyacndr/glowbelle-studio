<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Staff;
use App\Http\Requests\StoreBookingRequest;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $user = \Auth::user();
        if (!$user) return redirect()->route('login');
        $bookings = $user->bookings()
            ->with(['services', 'staff', 'payments'])
            ->latest()
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $services = Service::all();
        $staffs = Staff::all();

        return view('customer.bookings.create', compact('services', 'staffs'));
    }

    public function store(StoreBookingRequest $request)
    {
        $validated = $request->validated();

        // Get service price
        $service = Service::find($validated['service_id']);
        
        $booking = auth()->user()->bookings()->create([
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'staff_id' => $validated['staff_id'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
            'estimated_price' => $service->price,
            'payment_method' => $validated['payment_method'],
        ]);

        // Add service to booking
        $booking->bookingDetails()->create([
            'service_id' => $service->id,
            'price' => $service->price,
        ]);

        // Handle DP proof upload
        if ($request->hasFile('dp_proof')) {
            $path = $request->file('dp_proof')->store('dp-proofs', 'public');
            $booking->update(['dp_proof' => $path]);
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil dibuat! Silakan cek riwayat booking Anda.')
            ->with('new_booking_id', $booking->id);
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);

        return view('customer.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        $this->authorize('update', $booking);

        if ($booking->status === 'cancelled') {
            return redirect()->back()->with('error', 'Booking sudah dibatalkan sebelumnya.');
        }

        if ($booking->status === 'completed') {
            return redirect()->back()->with('error', 'Booking yang sudah selesai tidak bisa dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Booking berhasil dibatalkan.');
    }

    public function downloadInvoice(Booking $booking)
    {
        $this->authorize('view', $booking);

        return view('customer.bookings.invoice', compact('booking'));
    }
}
