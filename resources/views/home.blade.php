@extends('layouts.barber-public')

@section('title', 'Flo Barbershop - Status Antrean')

@section('content') 
    <div class="max-w-4xl mx-auto px-4 py-12">
        
        <div class="text-center space-y-2 mb-6">
            <span class="text-xs tracking-[0.2em] uppercase font-semibold text-indigo-400">Status Antrean Langsung</span>
            <h2 class="font-serif text-3xl sm:text-4xl text-white">Sekarang Melayani</h2>
        </div>

        <div class="bg-gradient-to-b from-slate-900/60 to-slate-950/60 border border-slate-800/80 rounded-2xl p-10 text-center shadow-2xl backdrop-blur-sm max-w-2xl mx-auto mb-6">
            <h1 class="font-serif text-6xl sm:text-7xl font-light text-indigo-100 tracking-wide my-4">
                @if($sedang_dilayani->isNotEmpty())
                    A-{{ str_pad($sedang_dilayani->first()->nomor_antrean, 2, '0', STR_PAD_LEFT) }}
                @else
                    --
                @endif
            </h1>
            <p class="text-xs uppercase tracking-widest text-slate-500 font-medium">Nomor Antrean Saat Ini</p>
        </div>

        <div class="grid grid-cols-3 gap-3 max-w-2xl mx-auto mb-6 text-center">
            <div class="bg-slate-900/40 border border-slate-800/40 rounded-xl p-3">
                <span class="block text-xl font-bold text-white">{{ str_pad($menunggu->total(), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="text-[10px] uppercase tracking-wider text-slate-500">Total Menunggu</span>
            </div>
            <div class="bg-slate-900/40 border border-slate-800/40 rounded-xl p-3">
                <span class="block text-xl font-bold text-white">{{ $estimasi_tunggu ?? 0 }} Min</span>
                <span class="text-[10px] uppercase tracking-wider text-slate-500">Estimasi Tunggu</span>
            </div>
            <div class="bg-slate-900/40 border border-slate-800/40 rounded-xl p-3">
                <span class="block text-xl font-bold text-emerald-400">{{ $barbers_aktif->count() }}</span>
                <span class="text-[10px] uppercase tracking-wider text-slate-500 block">Barber Siaga</span>
            </div>
        </div>

        <div class="max-w-2xl mx-auto mb-10">
            <div class="bg-slate-950/40 border border-slate-900 rounded-xl p-4">
                <p class="text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-3 text-center"> BARBER YANG BERTUGAS HARI INI</p>
                
                @if($barbers_aktif->isEmpty())
                    <p class="text-slate-600 text-xs text-center py-2 italic">Belum ada barber yang aktif hari ini.</p>
                @else
                    <div class="flex flex-wrap justify-center gap-3">
                        @foreach($barbers_aktif as $barber)
                            <div class="bg-[#070d18] border border-slate-800/60 rounded-lg px-4 py-2 flex items-center gap-2 shadow-sm">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </span>
                                <span class="text-xs font-medium text-slate-300">{{ $barber->nama }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 max-w-xl mx-auto mb-24">
            <a href="{{ route('antrean.create') }}" class="w-full sm:w-auto bg-indigo-100 text-slate-950 px-8 py-3.5 rounded-lg text-sm font-bold tracking-wider uppercase text-center hover:bg-white transition shadow-lg shadow-indigo-950/20">
                Ambil Antrean Sekarang
            </a>
            <a href="#detail-antrean" class="w-full sm:w-auto border border-slate-700 text-slate-300 px-8 py-3.5 rounded-lg text-sm font-semibold tracking-wider uppercase text-center hover:bg-slate-900/60 transition">
                Lihat Detail Antrean
            </a>
        </div>

        <div class="mb-24">
            <div class="text-center mb-12">
                <h3 class="font-serif text-2xl sm:text-3xl text-white">Layanan Eksklusif</h3>
                <div class="w-12 h-[1px] bg-slate-700 mx-auto mt-3"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-950/40 border border-slate-900 rounded-xl p-6 flex flex-col justify-between hover:border-slate-800 transition">
                    <div>
                        <span class="text-xl text-indigo-400 block mb-4">✂️</span>
                        <h4 class="text-white font-medium mb-2">Gentleman's Cut</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">Potongan rambut presisi yang disesuaikan dengan bentuk wajah dan gaya hidup Anda.</p>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-900/80 pt-4 mt-6 text-[11px]">
                        <div><span class="text-slate-500 uppercase block">DURASI</span><span class="text-slate-300 font-medium">20 Menit</span></div>
                        <span class="text-white font-semibold">IDR 30K</span>
                    </div>
                </div>

                <div class="bg-slate-950/40 border border-slate-900 rounded-xl p-6 flex flex-col justify-between hover:border-slate-800 transition">
                    <div>
                        <span class="text-xl text-indigo-400 block mb-4">🧔</span>
                        <h4 class="text-white font-medium mb-2">Beard Trim</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">Pembentukan janggut yang rapi dengan teknik gradasi dan handuk hangat premium.</p>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-900/80 pt-4 mt-6 text-[11px]">
                        <div><span class="text-slate-500 uppercase block">DURASI</span><span class="text-slate-300 font-medium">10 Menit</span></div>
                        <span class="text-white font-semibold">IDR 20K</span>
                    </div>
                </div>

                <div class="bg-slate-950/40 border border-slate-900 rounded-xl p-6 flex flex-col justify-between hover:border-slate-800 transition">
                    <div>
                        <span class="text-xl text-indigo-400 block mb-4">🧖‍♂️</span>
                        <h4 class="text-white font-medium mb-2">Luxury Shave</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">Pengalaman mencukur lengkap dengan handuk uap, pijatan wajah dan pijatan kepala.</p>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-900/80 pt-4 mt-6 text-[11px]">
                        <div><span class="text-slate-500 uppercase block">DURASI</span><span class="text-slate-300 font-medium">25 Menit</span></div>
                        <span class="text-white font-semibold">IDR 40K</span>
                    </div>
                </div>
            </div>
        </div>

        <div id="detail-antrean" class="space-y-8 border-t border-slate-900 pt-12">
            
            <div class="bg-slate-900/30 border border-slate-900 rounded-xl p-6">
                <h3 class="text-lg font-medium text-white mb-4">💈 Sedang Proses Pelayanan</h3>
                @if($sedang_dilayani->isEmpty())
                    <p class="text-slate-500 text-xs py-2">Belum ada pelanggan yang sedang dilayani atau dalam tahap finishing.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($sedang_dilayani as $item)
                        <div class="bg-slate-950/50 border border-slate-800/60 rounded-lg p-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="text-2xl font-bold text-indigo-400">#{{ sprintf('%02d', $item->nomor_antrean) }}</div>
                                <div>
                                    <p class="font-medium text-sm text-slate-200">{{ $item->nama_pelanggan }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->layanan->nama_layanan }}</p>
                                    @if($item->barber)
                                        <p class="text-[11px] text-indigo-300 mt-0.5">✂️ Barber: {{ $item->barber->nama }}</p>
                                    @endif
                                </div>
                            </div>
                            <div>
                                @if($item->status == 'finishing')
                                    <span class="text-[10px] font-semibold uppercase px-2 py-1 bg-amber-950/60 border border-amber-900/50 text-amber-400 rounded-md">Finishing</span>
                                @else
                                    <span class="text-[10px] font-semibold uppercase px-2 py-1 bg-indigo-950/60 border border-indigo-900/50 text-indigo-400 rounded-md">Melayani</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-slate-900/30 border border-slate-900 rounded-xl p-6">
                <h3 class="text-lg font-medium text-white mb-4">⏳ Daftar Menunggu ({{ $menunggu->total() }} Orang)</h3>
                @if($menunggu->isEmpty())
                    <p class="text-slate-500 text-xs py-2">Antrean kosong atau tidak ada yang menunggu.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-300 mb-4">
                            <thead>
                                <tr class="border-b border-slate-800 text-slate-500">
                                    <th class="pb-3 font-medium">No.</th>
                                    <th class="pb-3 font-medium">Nama Pelanggan</th>
                                    <th class="pb-3 font-medium">Pilihan Layanan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-900">
                                @foreach($menunggu as $item)
                                <tr>
                                    <td class="py-3 font-bold text-indigo-400">#{{ sprintf('%02d', $item->nomor_antrean) }}</td>
                                    <td class="py-3 text-slate-200">{{ $item->nama_pelanggan }}</td>
                                    <td class="py-3 text-slate-400">{{ $item->layanan->nama_layanan }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 pt-2 border-t border-slate-900/40">
                        {{ $menunggu->links() }}
                    </div>
                @endif
            </div>

        </div>

    </div>
@endsection