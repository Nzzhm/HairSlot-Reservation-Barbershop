<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Flo Barbershop Admin') }}</title>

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
        
        <div class="min-h-screen flex flex-col justify-between">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-[#070c16]/50 border-b border-slate-900">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 text-white font-serif text-lg tracking-wider">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-grow py-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    
                    @if(session('success'))
                        <div class="bg-emerald-950/40 border border-emerald-900/50 text-emerald-400 px-4 py-3 rounded-xl text-xs flex items-center gap-2 shadow-lg mb-6">
                            <span class="flex h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>

            <footer class="bg-[#060a12] border-t border-slate-900 py-4 text-center text-[10px] text-slate-600 uppercase tracking-widest">
                Flo Barbershop Executive Management Control — Secure Session
            </footer>
        </div>

    </body>
</html>