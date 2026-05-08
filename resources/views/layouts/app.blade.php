<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GlowBelle Studio - Premium Beauty Salon Bali')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --blush: #F2A7C3;
            --rose: #D4748F;
            --mocha: #7C5C52;
            --cream: #FDF6F0;
            --gold: #C9A96E;
            --dark: #1A1A2E;
        }
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        .gradient-pink { background: linear-gradient(135deg, #F2A7C3 0%, #D4748F 100%); }
        .gradient-warm { background: linear-gradient(135deg, #FDF6F0 0%, #F9E8E0 100%); }
        .text-blush { color: #F2A7C3; }
        .text-rose { color: #D4748F; }
        .text-mocha { color: #7C5C52; }
        .bg-cream { background-color: #FDF6F0; }
        .border-blush { border-color: #F2A7C3; }
        .btn-primary {
            background: linear-gradient(135deg, #F2A7C3, #D4748F);
            color: white;
            padding: 0.625rem 1.5rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(212,116,143,0.3);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(212,116,143,0.4); }
        .btn-secondary {
            background: white;
            color: #D4748F;
            border: 2px solid #D4748F;
            padding: 0.625rem 1.5rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-secondary:hover { background: #D4748F; color: white; transform: translateY(-2px); }
        .card-hover { transition: all 0.3s; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .glass { background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); }
        .badge-status-pending { background: #FEF3C7; color: #92400E; }
        .badge-status-approved { background: #D1FAE5; color: #065F46; }
        .badge-status-rejected { background: #FEE2E2; color: #991B1B; }
        .badge-status-completed { background: #DBEAFE; color: #1E40AF; }
        .badge-status-cancelled { background: #F3F4F6; color: #374151; }
        .badge-status-waiting { background: #EDE9FE; color: #5B21B6; }
        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #D4748F; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 antialiased">
    @include('layouts.navbar')

    @if(auth()->check() && auth()->user()->isAdmin())
        @include('layouts.admin-sidebar')
        <div class="ml-64 pt-16">
            @yield('content')
        </div>
    @else
        <div class="pt-16">
            @yield('content')
        </div>
    @endif

    @include('layouts.footer')

    <!-- Toast -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 space-y-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            showToast(@json(session('success')), 'success');
        @endif
        @if(session('error'))
            showToast(@json(session('error')), 'error');
        @endif

        function showToast(message, type = 'success') {
            const colors = { success: 'from-green-500 to-emerald-500', error: 'from-red-500 to-rose-500' };
            const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle' };
            const toast = document.createElement('div');
            toast.className = `flex items-center gap-3 px-5 py-4 rounded-2xl text-white shadow-2xl bg-gradient-to-r ${colors[type]} transform translate-x-full transition-transform duration-300`;
            toast.innerHTML = `<i class="fas ${icons[type]} text-lg"></i><span class="font-medium text-sm">${message}</span>`;
            document.getElementById('toast-container').appendChild(toast);
            setTimeout(() => toast.classList.remove('translate-x-full'), 50);
            setTimeout(() => { toast.classList.add('translate-x-full'); setTimeout(() => toast.remove(), 300); }, 4000);
        }
    </script>
    @stack('scripts')
</body>
</html>
