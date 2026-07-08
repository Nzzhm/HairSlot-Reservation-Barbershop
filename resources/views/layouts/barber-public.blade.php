<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FLO BARBERSHOP')</title>
    
    <!-- Fonts Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="antialiased bg-[#0b121f] text-slate-200 min-h-screen flex flex-col justify-between selection:bg-indigo-500 selection:text-white">

    <!-- Header Publik Simpel Tanpa Auth Dropdown -->
    <header class="border-b border-slate-800/60 backdrop-blur-md bg-[#0b121f]/80 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/logo2.png') }}" alt="FLO BARBERSHOP" class="h-12">
            </a>
            <div class="flex items-center gap-6 text-xs tracking-wider uppercase font-medium text-slate-400">
                <a href="{{ route('home') }}" class="text-white border-b-2 border-slate-400 pb-1">Status</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white transition">Panel Admin</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-white transition">Login</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Publik -->
    <footer class="bg-[#080d18] border-t border-slate-900 pt-12 pb-6 text-xs text-slate-400">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
            <div>
                <h3 class="font-serif text-base tracking-widest text-white font-bold mb-3">FLO BARBERSHOP</h3>
                <p class="leading-relaxed text-slate-400">Elevasi standar grooming pria di pusat kota. Kami menggabungkan tradisi dengan teknologi untuk pengalaman terbaik.</p>
            </div>
            <div>
                <h4 class="font-semibold tracking-wider text-white uppercase mb-3">Lokasi</h4>
                <p class="leading-relaxed">Jl. Jalan, Kec. Kecamatan<br>Kab. Bandung<br>(Lokasi disamarkan)</p>
            </div>
            <div>
                <h4 class="font-semibold tracking-wider text-white uppercase mb-3">Jam Operasional</h4>
                <p class="leading-relaxed">Senin - Minggu<br>10:00 - 21:00 WIB</p>
            </div>
        </div>
        <div class="max-w-6xl mx-auto px-6 border-t border-slate-900/60 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-slate-500">
            <p>&copy; 2026 FLO Barbershop Executive. <br>All rights reserved.</p>
            <div class="flex gap-4 text-sm">
                <a href="#" class="hover:text-slate-300">Share</a>
                <a href="#" class="hover:text-slate-300">Email</a>
                <a href="#" class="hover:text-slate-300">Map</a>
            </div>
        </div>
    </footer>

</body>
</html>