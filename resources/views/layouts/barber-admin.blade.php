<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel - Flo Barbershop')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="antialiased bg-[#090f1c] text-slate-200 min-h-screen flex flex-col justify-between selection:bg-indigo-500 selection:text-white">

    <div class="border-b border-slate-800/60 backdrop-blur-md bg-[#090f1c]/90 sticky top-0 z-50">
        @include('layouts.navigation')
    </div>

    <main class="flex-grow py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="max-w-5xl mx-auto mb-6 bg-emerald-950/40 border border-emerald-900/50 text-emerald-400 px-4 py-3 rounded-xl text-xs flex items-center gap-2 shadow-lg shadow-emerald-950/10">
                    <span class="flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="bg-[#060a12] border-t border-slate-900 py-4 text-center text-[10px] text-slate-600 uppercase tracking-widest">
        Flo Barbershop Management Control — Secure Session
    </footer>

</body>
</html>