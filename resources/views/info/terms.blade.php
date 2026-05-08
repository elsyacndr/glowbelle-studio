@extends('layouts.app')

@section('title', 'Terms & Conditions - GlowBelle Studio Bali')

@section('content')
<div class="py-16 text-center" style="background: linear-gradient(135deg, #FDF6F0, #F9E0E8);">
    <span class="text-rose text-sm font-semibold uppercase tracking-widest">Legal</span>
    <h1 class="font-display text-5xl font-bold text-mocha mt-2 mb-4">Terms & Conditions</h1>
    <p class="text-gray-500">Last updated: January 2025</p>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white rounded-3xl shadow-md p-10 space-y-8">

        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-100 flex items-start gap-4">
            <i class="fas fa-file-contract text-amber-500 text-xl mt-0.5"></i>
            <p class="text-amber-700 text-sm leading-relaxed">
                Please read these Terms and Conditions carefully before using GlowBelle Studio's services. By booking or using our services, you agree to be bound by these terms.
            </p>
        </div>

        @foreach([
            ['title' => '1. Booking & Reservations', 'content' => 'All bookings must be made through our official website or by contacting us directly. A booking is confirmed only after you receive a confirmation notification. We reserve the right to decline bookings at our discretion.'],
            ['title' => '2. Cancellation Policy', 'content' => 'Cancellations must be made at least 24 hours before your scheduled appointment. Late cancellations or no-shows may result in a cancellation fee. Deposits paid for bookings are non-refundable unless cancelled within the allowed timeframe.'],
            ['title' => '3. Deposit & Payment', 'content' => 'A deposit may be required to secure your booking. The remaining balance is due at the time of service. We accept cash, bank transfer, and credit card payments. All prices are listed in Indonesian Rupiah (IDR).'],
            ['title' => '4. Service Standards', 'content' => 'We strive to deliver the highest quality services. If you are unsatisfied with a service, please inform us immediately. We will make reasonable efforts to address your concerns. Complaints raised after leaving the studio may not be eligible for remediation.'],
            ['title' => '5. Health & Safety', 'content' => 'Clients with known allergies or skin conditions must inform our staff before any treatment. GlowBelle Studio is not liable for adverse reactions resulting from undisclosed medical conditions. We reserve the right to refuse service if we believe it may harm the client.'],
            ['title' => '6. Intellectual Property', 'content' => 'All content on our website, including images, text, and designs, is the property of GlowBelle Studio and is protected by copyright law. You may not reproduce or distribute our content without prior written permission.'],
            ['title' => '7. Limitation of Liability', 'content' => 'GlowBelle Studio is not liable for any indirect, incidental, or consequential damages arising from the use of our services. Our total liability shall not exceed the amount paid for the specific service in question.'],
            ['title' => '8. Governing Law', 'content' => 'These Terms and Conditions are governed by the laws of the Republic of Indonesia. Any disputes shall be resolved through the courts of Badung Regency, Bali, Indonesia.'],
        ] as $section)
            <div>
                <h2 class="font-display text-xl font-bold text-mocha mb-3">{{ $section['title'] }}</h2>
                <p class="text-gray-600 leading-relaxed">{{ $section['content'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
