@extends('layouts.app')

@section('title', 'New Booking - GlowBelle Studio')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-3xl font-bold mb-8" style="color: #8B6F62;">Create New Booking</h1>

            <form action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" id="bookingForm">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div>
                            <label for="service_id" class="block text-lg font-semibold mb-3" style="color: #8B6F62;">
                                <i class="fas fa-spa mr-2"></i>Select Service *
                            </label>
                            <select name="service_id" id="service_id" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                                <option value="">-- Choose a Service --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" data-price="{{ $service->price }}">
                                        {{ $service->name }} - Rp{{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="booking_date" class="block text-lg font-semibold mb-3" style="color: #8B6F62;">
                                <i class="fas fa-calendar mr-2"></i>Booking Date *
                            </label>
                            <input type="date" name="booking_date" id="booking_date" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                            @error('booking_date')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="booking_time" class="block text-lg font-semibold mb-3" style="color: #8B6F62;">
                                <i class="fas fa-clock mr-2"></i>Booking Time *
                            </label>
                            <input type="time" name="booking_time" id="booking_time" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                            @error('booking_time')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="staff_id" class="block text-lg font-semibold mb-3" style="color: #8B6F62;">
                                <i class="fas fa-user-tie mr-2"></i>Select Therapist
                            </label>
                            <select name="staff_id" id="staff_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                                <option value="">-- Choose Therapist (Optional) --</option>
                                @foreach($staffs as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }} - {{ $staff->specialist }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label for="notes" class="block text-lg font-semibold mb-3" style="color: #8B6F62;">
                                <i class="fas fa-comment mr-2"></i>Special Notes
                            </label>
                            <textarea name="notes" id="notes" rows="3" placeholder="Write any special requests or preferences..." class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400"></textarea>
                        </div>

                        <div>
                            <label for="dp_proof" class="block text-lg font-semibold mb-3" style="color: #8B6F62;">
                                <i class="fas fa-image mr-2"></i>Upload Deposit Proof
                            </label>
                            <input type="file" name="dp_proof" id="dp_proof" accept="image/*" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                            <p class="text-gray-500 text-sm mt-2">Max 2MB, formats: JPEG, PNG, JPG, GIF</p>
                        </div>

                        <div>
                            <label for="payment_method" class="block text-lg font-semibold mb-3" style="color: #8B6F62;">
                                <i class="fas fa-credit-card mr-2"></i>Payment Method *
                            </label>
                            <select name="payment_method" id="payment_method" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-pink-400">
                                <option value="">-- Select Method --</option>
                                <option value="cash">Cash</option>
                                <option value="bank transfer">Bank Transfer</option>
                                <option value="credit card">Credit Card</option>
                            </select>
                            @error('payment_method')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-6 rounded-lg" style="background-color: #FFF6E9;">
                    <h3 class="text-xl font-bold mb-4" style="color: #8B6F62;">Summary</h3>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700">Service Price:</span>
                        <span id="price-display" class="font-semibold">Rp0</span>
                    </div>
                    <div class="border-t border-gray-300 pt-2 flex justify-between font-bold text-lg" style="color: #D9A5A5;">
                        <span>Total:</span>
                        <span id="total-display">Rp0</span>
                    </div>
                </div>

                <div class="mt-8 flex gap-4">
                    <a href="{{ route('bookings.index') }}" class="px-8 py-3 rounded-lg bg-gray-300 text-gray-700 font-semibold transition hover:bg-gray-400">
                        Cancel
                    </a>
                    <button type="button" id="confirmBtn" class="px-8 py-3 rounded-lg text-white font-semibold transition hover:shadow-lg flex-1" style="background-color: #D9A5A5;">
                        <i class="fas fa-check mr-2"></i>Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('service_id').addEventListener('change', function() {
    const price = parseFloat(this.options[this.selectedIndex].dataset.price) || 0;
    const fmt = 'Rp' + price.toLocaleString('id-ID', {maximumFractionDigits: 0});
    document.getElementById('price-display').textContent = fmt;
    document.getElementById('total-display').textContent = fmt;
});
document.getElementById('booking_date').min = new Date().toISOString().split('T')[0];

document.getElementById('confirmBtn').addEventListener('click', function () {
    const form = document.getElementById('bookingForm');

    // Validate required fields first
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const serviceName = document.getElementById('service_id').options[document.getElementById('service_id').selectedIndex]?.text ?? '-';
    const date = document.getElementById('booking_date').value;
    const time = document.getElementById('booking_time').value;
    const total = document.getElementById('total-display').textContent;

    Swal.fire({
        title: 'Confirm Booking',
        html: `
            <div class="text-left space-y-3 mt-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Service</span>
                    <span class="font-semibold text-gray-700">${serviceName.split(' - ')[0]}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Date</span>
                    <span class="font-semibold text-gray-700">${date}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Time</span>
                    <span class="font-semibold text-gray-700">${time}</span>
                </div>
                <hr class="my-2">
                <div class="flex justify-between text-sm font-bold">
                    <span style="color:#7C5C52">Total</span>
                    <span style="color:#D4748F">${total}</span>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check mr-1"></i> Yes, Confirm',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#D4748F',
        cancelButtonColor: '#9CA3AF',
        borderRadius: '1rem',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6',
            cancelButton: 'rounded-xl px-6',
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Processing Booking...',
                html: '<p class="text-gray-500 text-sm">Please wait a moment</p>',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => { Swal.showLoading(); }
            });
            form.submit();
        }
    });
});
</script>
@endpush
@endsection
