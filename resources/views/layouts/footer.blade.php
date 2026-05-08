<footer class="bg-gray-900 text-gray-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <!-- Brand -->
            <div class="md:col-span-1">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl gradient-pink flex items-center justify-center shadow-lg">
                        <i class="fas fa-spa text-white"></i>
                    </div>
                    <div>
                        <span class="font-display font-bold text-xl text-white block leading-none">GlowBelle</span>
                        <span class="text-xs text-rose font-medium tracking-widest uppercase">Studio · Bali</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed mb-5">
                    Premium beauty salon in the heart of Seminyak, Bali. Specialists in nail art, eyelash extensions, and top-tier beauty treatments.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center hover:bg-pink-500 transition-colors text-sm">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center hover:bg-pink-500 transition-colors text-sm">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center hover:bg-green-500 transition-colors text-sm">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Services -->
            <div>
                <h4 class="font-semibold text-white mb-5 text-sm uppercase tracking-wider">Services</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('services.index') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>Nail Art</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>Eyelash Extensions</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>Nail Extension</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>Lash Lift</a></li>
                </ul>
            </div>

            <!-- Information -->
            <div>
                <h4 class="font-semibold text-white mb-5 text-sm uppercase tracking-wider">Information</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('info.about') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>About Us</a></li>
                    <li><a href="{{ route('info.privacy') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>Privacy Policy</a></li>
                    <li><a href="{{ route('info.terms') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>Terms & Conditions</a></li>
                    <li><a href="{{ route('info.faq') }}" class="hover:text-rose transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-rose"></i>FAQ</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-semibold text-white mb-5 text-sm uppercase tracking-wider">Contact & Location</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-map-marker-alt text-rose text-xs"></i>
                        </div>
                        <span>Jl. Kayu Aya No. 28, Seminyak, Kuta, Badung, Bali 80361</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-rose text-xs"></i>
                        </div>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-rose text-xs"></i>
                        </div>
                        <span>hello@glowbelle.id</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-rose text-xs"></i>
                        </div>
                        <span>Daily: 09:00 – 20:00 WITA</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col md:flex-row justify-between items-center gap-3">
            <p class="text-xs text-gray-500">&copy; {{ date('Y') }} GlowBelle Studio Bali. All rights reserved.</p>
            <p class="text-xs text-gray-500">Made with <i class="fas fa-heart text-rose mx-1"></i> in Bali, Indonesia</p>
        </div>
    </div>
</footer>
