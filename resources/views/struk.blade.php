@extends('layouts.barber-public')

@section('title', 'Nomor Antrean Kamu - Flo Barbershop')

@section('content')
<div class="max-w-md mx-auto px-4 py-16 flex items-center justify-center">

    <div class="bg-gradient-to-b from-slate-900/90 to-slate-950/90 border border-slate-800 rounded-2xl p-8 w-full shadow-2xl backdrop-blur-sm text-center relative overflow-hidden">
        
        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-indigo-500 to-transparent"></div>

        <p class="text-[10px] tracking-[0.2em] uppercase font-bold text-slate-500 mb-2">NOMOR ANTREAN KAMU</p>

        <h1 class="font-serif text-6xl sm:text-7xl font-light text-indigo-100 tracking-wide my-4">
            A-{{ str_pad($antrean->nomor_antrean, 2, '0', STR_PAD_LEFT) }}
        </h1>

        <div class="mb-6">
            @if($antrean->status == 'menunggu')
                <span class="text-[11px] font-semibold uppercase tracking-wider px-3 py-1 bg-slate-950 border border-slate-800 text-slate-400 rounded-full inline-flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Menunggu Giliran
                </span>
            @elseif($antrean->status == 'sedang_dilayani')
                <span class="text-[11px] font-semibold uppercase tracking-wider px-3 py-1 bg-indigo-950/60 border border-indigo-900/50 text-indigo-400 rounded-full inline-flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-400 animate-pulse"></span> Sedang Dipotong
                </span>
            @elseif($antrean->status == 'finishing')
                <span class="text-[11px] font-semibold uppercase tracking-wider px-3 py-1 bg-amber-950/60 border border-amber-900/50 text-amber-400 rounded-full inline-flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span> Tahap Finishing
                </span>
            @else
                <span class="text-[11px] font-semibold uppercase tracking-wider px-3 py-1 bg-emerald-950/60 border border-emerald-900/50 text-emerald-400 rounded-full inline-flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Selesai
                </span>
            @endif
        </div>

        <div class="border-t border-slate-900/80 mt-8 pt-6 space-y-4 text-left">
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500 uppercase tracking-wider">Nama Pelanggan</span>
                <span class="font-medium text-slate-200">{{ $antrean->nama_pelanggan }}</span>
            </div>
            
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500 uppercase tracking-wider">Layanan Premium</span>
                <span class="font-medium text-slate-200">{{ $antrean->layanan->nama_layanan }}</span>
            </div>
            
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500 uppercase tracking-wider">Harga Potong</span>
                <span class="font-semibold text-indigo-300">Rp{{ number_format($antrean->layanan->harga, 0, ',', '.') }}</span>
            </div>

            <div class="border-t border-dashed border-slate-800/80 my-2"></div>
            
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500 uppercase tracking-wider">Antrean Di Depan</span>
                <span class="font-medium text-slate-200">
                    @if($sisa_antrean > 0)
                        {{ $sisa_antrean }} Orang
                    @else
                        <span class="text-emerald-400">Giliran Anda berikutnya!</span>
                    @endif
                </span>
            </div>
            
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500 uppercase tracking-wider">Estimasi Menunggu</span>
                <span class="font-medium text-slate-200">
                    @if($sisa_antrean > 0)
                        ± {{ $sisa_antrean * $antrean->layanan->durasi }} Menit
                    @else
                        <span class="text-emerald-400">Silakan bersiap</span>
                    @endif
                </span>
            </div>
        </div>

        <div class="mt-8">
            <a href="{{ route('home') }}"
                class="block w-full bg-indigo-100 hover:bg-white text-slate-950 py-3.5 rounded-lg text-xs font-bold tracking-wider uppercase transition shadow-lg shadow-indigo-950/10 text-center">
                Pantau Antrean Live
            </a>
        </div>

        <p class="text-slate-600 text-[10px] tracking-wide mt-5 uppercase">✂️ Flo Barbershop Executive — Terima kasih</p>
    </div>

</div>
@endsection