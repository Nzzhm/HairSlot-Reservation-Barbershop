@extends('layouts.barber-admin')

@section('title', 'Dashboard - Flo Barbershop Admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-10">
    
    <div>
        <h1 class="font-serif text-2xl sm:text-3xl text-white tracking-wide">Ringkasan Operasional</h1>
        <p class="text-xs text-slate-500 mt-1">Metrik performa data antrean langsung hari ini.</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-b from-slate-900/60 to-slate-950/60 border border-slate-800/60 rounded-xl p-5 shadow-xl">
            <p class="text-slate-500 text-[10px] uppercase tracking-wider font-semibold">Total Hari Ini</p>
            <p class="text-4xl font-light text-white mt-1 font-serif">{{ $total_antrean }}</p>
        </div>
        <div class="bg-gradient-to-b from-slate-900/60 to-slate-950/60 border border-slate-800/60 rounded-xl p-5 shadow-xl">
            <p class="text-amber-500 text-[10px] uppercase tracking-wider font-semibold">Menunggu</p>
            <p class="text-4xl font-light text-amber-400 mt-1 font-serif">{{ $menunggu }}</p>
        </div>
        <div class="bg-gradient-to-b from-slate-900/60 to-slate-950/60 border border-slate-800/60 rounded-xl p-5 shadow-xl">
            <p class="text-indigo-400 text-[10px] uppercase tracking-wider font-semibold">Sedang Dilayani</p>
            <p class="text-4xl font-light text-indigo-300 mt-1 font-serif">
                {{ $sedang_dilayani ? 'A-'.str_pad($sedang_dilayani->nomor_antrean, 2, '0', STR_PAD_LEFT) : '--' }}
            </p>
        </div>
        <div class="bg-gradient-to-b from-slate-900/60 to-slate-950/60 border border-slate-800/60 rounded-xl p-5 shadow-xl">
            <p class="text-emerald-500 text-[10px] uppercase tracking-wider font-semibold">Selesai</p>
            <p class="text-4xl font-light text-emerald-400 mt-1 font-serif">{{ $selesai }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="md:col-span-2 space-y-4">
            <div class="bg-gradient-to-b from-slate-900/40 to-slate-950/40 border border-slate-900 rounded-xl p-6 flex flex-col justify-between h-full">
                <div>
                    <span class="text-[10px] tracking-widest font-bold text-slate-500 block mb-2 uppercase">Sedang Berlangsung</span>
                    @if($sedang_dilayani)
                        <h2 class="font-serif text-3xl text-white font-light my-2">
                            A-{{ str_pad($sedang_dilayani->nomor_antrean, 2, '0', STR_PAD_LEFT) }}
                        </h2>
                        <p class="text-sm font-medium text-slate-300">{{ $sedang_dilayani->nama_pelanggan }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $sedang_dilayani->layanan->nama_layanan }}</p>
                    @else
                        <p class="text-slate-600 text-xs py-4 italic">Saat ini tidak ada nomor antrean yang aktif dilayani.</p>
                    @endif
                </div>
                <div class="mt-8 pt-4 border-t border-slate-900/60 flex justify-between items-center">
                    <span class="text-[11px] text-slate-500">Gunakan menu utama untuk modifikasi status data.</span>
                    <a href="{{ route('admin.antrean.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition">Kelola Antrean →</a>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-b from-slate-900/40 to-slate-950/40 border border-slate-900 rounded-xl p-6">
            <h3 class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-4">Status Barber</h3>
            <div class="space-y-3">
                @foreach($barbers as $barber)
                <div class="bg-[#070d18] border border-slate-900 rounded-lg p-3 flex justify-between items-center">
                    <span class="text-xs font-medium text-slate-300">{{ $barber->nama }}</span>
                    <div>
                        @if($barber->status === 'tersedia')
                            <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-950/60 border border-emerald-900/40 text-emerald-400">Siap</span>
                        @elseif($barber->status === 'melayani')
                            <span class="text-[10px] px-2 py-0.5 rounded bg-indigo-950/60 border border-indigo-900/40 text-indigo-400">Kerja</span>
                        @else
                            <span class="text-[10px] px-2 py-0.5 rounded bg-amber-950/60 border border-amber-900/40 text-amber-400">Rehat</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection