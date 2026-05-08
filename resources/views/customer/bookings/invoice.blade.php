<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->id }} - GlowBelle Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        @media print { .no-print { display: none; } body { print-color-adjust: exact; } }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="font-display text-3xl font-bold" style="color: #8B6F62;">GlowBelle Studio</h1>
                <p class="text-gray-500 text-sm">Premium Beauty Salon · Seminyak, Bali</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-bold text-gray-700">INVOICE</p>
                <p class="text-gray-500">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <hr class="mb-6" style="border-color: #D9A5A5;">

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <p class="text-gray-500 text-sm mb-1">Bill To</p>
                <p class="font-bold text-lg">{{ $booking->user->name }}</p>
                <p class="text-gray-600">{{ $booking->user->email }}</p>
                <p class="text-gray-600">{{ $booking->user->phone ?? '-' }}</p>
            </div>
            <div class="text-right">
                <p class="text-gray-500 text-sm mb-1">Invoice Date</p>
                <p class="font-semibold">{{ now()->format('d M Y') }}</p>
                <p class="text-gray-500 text-sm mt-2 mb-1">Booking Date</p>
                <p class="font-semibold">{{ $booking->booking_date->format('d M Y') }}</p>
                <p class="text-gray-500 text-sm mt-2 mb-1">Time</p>
                <p class="font-semibold">{{ $booking->booking_time }}</p>
            </div>
        </div>

        <table class="w-full mb-8">
            <thead>
                <tr style="background-color: #F8C8DC;">
                    <th class="text-left py-3 px-4 rounded-tl-lg">Service</th>
                    <th class="text-right py-3 px-4 rounded-tr-lg">Price</th>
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

        <div class="p-4 rounded-xl mb-8" style="background-color: #FFF6E9;">
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Payment Method</span>
                <span class="font-semibold capitalize">{{ $booking->payment_method }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Status</span>
                <span class="font-semibold capitalize">{{ $booking->status }}</span>
            </div>
        </div>

        @if($booking->staff)
            <div class="mb-8">
                <p class="text-gray-500 text-sm mb-1">Therapist</p>
                <p class="font-semibold">{{ $booking->staff->name }}</p>
            </div>
        @endif

        <div class="text-center text-gray-500 text-sm border-t pt-6">
            <p>Thank you for trusting GlowBelle Studio with your beauty needs.</p>
        </div>

        <div class="mt-6 flex gap-4 no-print">
            <button onclick="window.print()" class="px-6 py-2 rounded-lg text-white font-semibold" style="background-color: #D9A5A5;">
                <i class="fas fa-print mr-2"></i>Print Invoice
            </button>
            <a href="{{ route('bookings.show', $booking) }}" class="px-6 py-2 rounded-lg bg-gray-200 text-gray-700 font-semibold">Back</a>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</body>
</html>
