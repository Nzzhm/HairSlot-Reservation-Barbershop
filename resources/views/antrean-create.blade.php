@extends('layouts.barber-public')

@section('title', 'Flo Barbershop - Status Antrean')

@section('content') 
    <div class="max-w-md mx-auto px-4 py-16">

        <div class="bg-gradient-to-b from-slate-900/80 to-slate-950/80 border border-slate-800 rounded-2xl p-8 shadow-2xl backdrop-blur-sm">
            <div class="mb-6">
                <h2 class="font-serif text-2xl text-white">Isi Data Antrean</h2>
                <p class="text-xs text-slate-400 mt-1">Silakan lengkapi form di bawah untuk bergabung ke antrean digital.</p>
            </div>

            @if($errors->any())
                <div class="bg-red-950/40 border border-red-900/50 text-red-400 px-4 py-3 rounded-lg text-xs mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('antrean.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Anda</label>
                    <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                        placeholder="Contoh: Budi Santoso"
                        class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-4 py-3 text-slate-200 text-sm focus:outline-none focus:ring-1 focus:ring-slate-500 focus:border-slate-600 placeholder:text-slate-600 transition"
                        required>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pilih Layanan</label>
                    <select name="id_layanan"
                        class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-4 py-3 text-slate-200 text-sm focus:outline-none focus:ring-1 focus:ring-slate-500 focus:border-slate-600 appearance-none transition"
                        required>
                        <option value="" class="bg-[#0b121f]">-- Pilih Layanan Premium --</option>
                        @foreach($layanan as $item)
                            <option value="{{ $item->id }}" {{ old('id_layanan') == $item->id ? 'selected' : '' }} class="bg-[#0b121f]">
                                {{ $item->nama_layanan }} — Rp{{ number_format($item->harga, 0, ',', '.') }} ({{ $item->durasi }} min)
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-100 hover:bg-white text-slate-950 py-3.5 rounded-lg text-sm font-bold tracking-wider uppercase transition mt-4 shadow-lg shadow-indigo-950/10">
                    Ambil Antrean Sekarang
                </button>

                <a href="{{ route('home') }}"
                    class="block text-center text-xs text-slate-500 hover:text-slate-300 transition pt-2">
                    ← Kembali ke Status Antrean
                </a>
            </form>
        </div>

    </div>
@endsection