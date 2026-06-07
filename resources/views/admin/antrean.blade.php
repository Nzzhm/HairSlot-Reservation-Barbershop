@extends('layouts.barber-admin')

@section('title', 'Kelola Antrean - Flo Barbershop Admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <div>
        <h1 class="font-serif text-2xl text-white tracking-wide">Kelola Antrean Hari Ini</h1>
        <p class="text-xs text-slate-500 mt-1">Daftar registrasi nomor urut antrean harian pelanggan.</p>
    </div>

    @if($antrean->isEmpty())
        <div class="bg-slate-950/40 border border-slate-900 rounded-xl p-12 text-center text-slate-600 text-xs italic">
            Belum ada registrasi antrean masuk untuk hari ini.
        </div>
    @else
    <div class="bg-gradient-to-b from-slate-900/20 to-slate-950/20 border border-slate-900 rounded-xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#070d18] border-b border-slate-900 text-slate-500 uppercase font-semibold tracking-wider">
                        <th class="py-3.5 px-4">No. Urut</th>
                        <th class="py-3.5 px-4">Nama Pelanggan</th>
                        <th class="py-3.5 px-4">Layanan</th>
                        <th class="py-3.5 px-4">Tahapan Status</th>
                        <th class="py-3.5 px-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900 text-slate-300">
                    @foreach($antrean as $item)
                    <tr class="hover:bg-slate-900/30 transition">
                        <td class="py-3 px-4 font-serif text-lg font-bold text-indigo-400">
                            A-{{ str_pad($item->nomor_antrean, 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-3 px-4 text-sm font-medium text-slate-200">{{ $item->nama_pelanggan }}</td>
                        <td class="py-3 px-4 text-slate-400">{{ $item->layanan->nama_layanan }}</td>
                        <td class="py-3 px-4">
                            <form method="POST" action="{{ route('admin.antrean.updateStatus', $item->id) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                    class="bg-[#060a12] border border-slate-800 rounded-md px-2 py-1 text-[11px] text-slate-300 focus:outline-none focus:ring-1 focus:ring-slate-700 focus:border-slate-600 transition">
                                    @foreach(['menunggu','sedang_dilayani','finishing','selesai'] as $s)
                                        <option value="{{ $s }}" {{ $item->status === $s ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $s)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <form method="POST" action="{{ route('admin.antrean.destroy', $item->id) }}"
                                onsubmit="return confirm('Hapus permanen nomor antrean ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-[11px] text-red-400 hover:text-red-300 border border-red-950 bg-red-950/20 hover:bg-red-950/60 px-2.5 py-1 rounded transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection