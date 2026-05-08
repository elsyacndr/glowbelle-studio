@extends('layouts.app')

@section('title', 'FAQ - GlowBelle Studio Bali')

@section('content')
<div class="py-16 text-center" style="background: linear-gradient(135deg, #FDF6F0, #F9E0E8);">
    <span class="text-rose text-sm font-semibold uppercase tracking-widest">Help Center</span>
    <h1 class="font-display text-5xl font-bold text-mocha mt-2 mb-4">Frequently Asked Questions</h1>
    <p class="text-gray-500 max-w-xl mx-auto">Everything you need to know about GlowBelle Studio</p>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    @php
    $faqs = [
        ['category' => 'Bookings', 'icon' => 'fa-calendar', 'color' => 'from-pink-400 to-rose-400', 'items' => [
            ['q' => 'How do I make a booking?', 'a' => 'You can book online through our website by creating an account and selecting your preferred service, date, and therapist. You can also contact us via WhatsApp at +62 812-3456-7890.'],
            ['q' => 'Can I choose my therapist?', 'a' => 'Yes! When making a booking, you can select your preferred therapist from our available staff. If your preferred therapist is unavailable, we will suggest an equally qualified alternative.'],
            ['q' => 'How far in advance should I book?', 'a' => 'We recommend booking at least 2-3 days in advance, especially for weekends and holidays. Walk-ins are welcome but subject to availability.'],
            ['q' => 'Can I cancel or reschedule my booking?', 'a' => 'Yes, you can cancel or reschedule through your account dashboard. Please do so at least 24 hours before your appointment to avoid cancellation fees.'],
        ]],
        ['category' => 'Services', 'icon' => 'fa-spa', 'color' => 'from-purple-400 to-indigo-400', 'items' => [
            ['q' => 'How long do nail art services take?', 'a' => 'Service duration varies by type. Simple nail art takes 30-60 minutes, while more complex designs or extensions can take 90-180 minutes. Duration is listed on each service page.'],
            ['q' => 'How long do eyelash extensions last?', 'a' => 'Eyelash extensions typically last 3-4 weeks with proper care. We recommend a fill every 2-3 weeks to maintain fullness. Avoid oil-based products near your eyes to extend longevity.'],
            ['q' => 'Are your products safe for sensitive skin?', 'a' => 'Yes, we use premium, internationally certified products that are hypoallergenic and dermatologist-tested. Please inform our staff of any known allergies before your treatment.'],
            ['q' => 'Do you offer services for men?', 'a' => 'Absolutely! We welcome all clients regardless of gender. Our nail care and grooming services are suitable for everyone.'],
        ]],
        ['category' => 'Payments', 'icon' => 'fa-credit-card', 'color' => 'from-green-400 to-emerald-400', 'items' => [
            ['q' => 'What payment methods do you accept?', 'a' => 'We accept cash (IDR), bank transfer, and credit/debit cards. For online bookings, a deposit may be required via bank transfer.'],
            ['q' => 'Is a deposit required?', 'a' => 'For some services, a deposit is required to secure your booking. The deposit amount will be clearly stated during the booking process and is deducted from your final bill.'],
            ['q' => 'Are prices inclusive of tax?', 'a' => 'All prices displayed on our website are inclusive of applicable taxes. There are no hidden fees.'],
        ]],
        ['category' => 'Location & Hours', 'icon' => 'fa-map-marker-alt', 'color' => 'from-amber-400 to-orange-400', 'items' => [
            ['q' => 'Where are you located?', 'a' => 'We are located at Jl. Kayu Aya No. 28, Seminyak, Kuta, Badung, Bali 80361. We are easily accessible from most hotels in Seminyak and Kuta.'],
            ['q' => 'What are your opening hours?', 'a' => 'We are open daily from 09:00 to 20:00 WITA (Bali time). We are open on public holidays, but hours may vary — please check with us in advance.'],
            ['q' => 'Is parking available?', 'a' => 'Yes, we have ample parking available for both cars and motorcycles, free of charge for our clients.'],
        ]],
    ];
    @endphp

    <div class="space-y-10">
        @foreach($faqs as $group)
            <div>
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $group['color'] }} flex items-center justify-center shadow-md">
                        <i class="fas {{ $group['icon'] }} text-white text-sm"></i>
                    </div>
                    <h2 class="font-display text-2xl font-bold text-mocha">{{ $group['category'] }}</h2>
                </div>

                <div class="space-y-3">
                    @foreach($group['items'] as $i => $faq)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" x-data="{ open: false }">
                            <button class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors"
                                    onclick="toggleFaq(this)">
                                <span class="font-semibold text-gray-800 pr-4">{{ $faq['q'] }}</span>
                                <i class="fas fa-chevron-down text-rose text-sm flex-shrink-0 transition-transform duration-200 faq-icon"></i>
                            </button>
                            <div class="faq-answer hidden px-5 pb-5">
                                <p class="text-gray-600 leading-relaxed text-sm">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Still have questions -->
    <div class="mt-16 text-center p-10 rounded-3xl" style="background: linear-gradient(135deg, #FDF6F0, #F9E0E8);">
        <i class="fas fa-comments text-4xl text-rose mb-4 block"></i>
        <h3 class="font-display text-2xl font-bold text-mocha mb-3">Still have questions?</h3>
        <p class="text-gray-500 mb-6">Our team is happy to help you with anything you need.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="https://wa.me/6281234567890" target="_blank" class="btn-primary">
                <i class="fab fa-whatsapp"></i> Chat on WhatsApp
            </a>
            <a href="mailto:hello@glowbelle.id" class="btn-secondary">
                <i class="fas fa-envelope"></i> Send Email
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleFaq(btn) {
    const answer = btn.nextElementSibling;
    const icon = btn.querySelector('.faq-icon');
    const isOpen = !answer.classList.contains('hidden');
    answer.classList.toggle('hidden', isOpen);
    icon.style.transform = isOpen ? '' : 'rotate(180deg)';
}
</script>
@endpush
@endsection
