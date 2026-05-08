@extends('layouts.app')

@section('title', 'Privacy Policy - GlowBelle Studio Bali')

@section('content')
<div class="py-16 text-center" style="background: linear-gradient(135deg, #FDF6F0, #F9E0E8);">
    <span class="text-rose text-sm font-semibold uppercase tracking-widest">Legal</span>
    <h1 class="font-display text-5xl font-bold text-mocha mt-2 mb-4">Privacy Policy</h1>
    <p class="text-gray-500">Last updated: January 2025</p>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white rounded-3xl shadow-md p-10 space-y-8">

        <div class="p-5 rounded-2xl bg-blue-50 border border-blue-100 flex items-start gap-4">
            <i class="fas fa-shield-alt text-blue-500 text-xl mt-0.5"></i>
            <p class="text-blue-700 text-sm leading-relaxed">
                At GlowBelle Studio, we are committed to protecting your personal information and your right to privacy. This policy explains how we collect, use, and safeguard your data.
            </p>
        </div>

        @foreach([
            ['title' => '1. Information We Collect', 'content' => 'We collect information you provide directly to us when you create an account, make a booking, or contact us. This includes your name, email address, phone number, and booking preferences. We may also collect usage data such as pages visited and features used within our platform.'],
            ['title' => '2. How We Use Your Information', 'content' => 'We use the information we collect to: process and manage your bookings, send booking confirmations and reminders, improve our services and user experience, communicate with you about promotions and updates (with your consent), and comply with legal obligations.'],
            ['title' => '3. Information Sharing', 'content' => 'We do not sell, trade, or rent your personal information to third parties. We may share your information with our staff members solely for the purpose of fulfilling your booking. We may also disclose information when required by law or to protect our rights.'],
            ['title' => '4. Data Security', 'content' => 'We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. Your password is encrypted and never stored in plain text.'],
            ['title' => '5. Cookies', 'content' => 'Our website uses cookies to enhance your browsing experience, remember your preferences, and analyze site traffic. You can control cookie settings through your browser preferences. Disabling cookies may affect some features of our website.'],
            ['title' => '6. Your Rights', 'content' => 'You have the right to access, correct, or delete your personal information at any time. You may also opt out of marketing communications. To exercise these rights, please contact us at hello@glowbelle.id.'],
            ['title' => '7. Changes to This Policy', 'content' => 'We may update this Privacy Policy from time to time. We will notify you of any significant changes by posting the new policy on this page with an updated date. Your continued use of our services after changes constitutes acceptance of the updated policy.'],
            ['title' => '8. Contact Us', 'content' => 'If you have any questions about this Privacy Policy, please contact us at: hello@glowbelle.id or +62 812-3456-7890. GlowBelle Studio, Jl. Kayu Aya No. 28, Seminyak, Bali 80361, Indonesia.'],
        ] as $section)
            <div>
                <h2 class="font-display text-xl font-bold text-mocha mb-3">{{ $section['title'] }}</h2>
                <p class="text-gray-600 leading-relaxed">{{ $section['content'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
