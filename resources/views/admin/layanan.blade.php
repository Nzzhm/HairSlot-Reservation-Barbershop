@extends('layouts.barber-admin')

@section('title', 'Kelola Layanan - Admin Control')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <div>
        <h1 class="font-serif text-2xl text-white tracking-wide">Konfigurasi Katalog Layanan</h1>
        <p class="text-xs text-slate-500 mt-1">Atur variasi treatment, estimasi durasi potong, dan daftar biaya.</p>
    </div>

    <div class="bg-gradient-to-b from-slate-900/60 to-slate-950/60 border border-slate-800/80 rounded-xl p-5 shadow-xl">
        <h2 class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-4">Tambah Layanan Premium Baru</h2>
        <form method="POST" action="{{ route('admin.layanan.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            @csrf
            <div class="sm:col-span-2">
                <input type="text" name="nama_layanan" placeholder="Nama Layanan (Contoh: Cut Long Trim)"
                    class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-slate-300 focus:outline-none focus:ring-1 focus:ring-slate-700 focus:border-slate-600 placeholder:text-slate-600 transition" required>
            </div>
            <div>
                <input type="number" name="harga" placeholder="Biaya / Harga (Rp)"
                    class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-slate-300 focus:outline-none focus:ring-1 focus:ring-slate-700 focus:border-slate-600 placeholder:text-slate-600 transition" required>
            </div>
            <div class="flex gap-2">
                <input type="number" name="durasi" placeholder="Menit"
                    class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-slate-300 focus:outline-none focus:ring-1 focus:ring-slate-700 focus:border-slate-600 placeholder:text-slate-600 transition" required>
                <button class="bg-indigo-100 hover:bg-white text-slate-950 px-4 py-2 rounded-lg font-bold uppercase tracking-wider transition">
                    Tambah
                </button>
            </div>
        </form>
    </div>

    <div class="bg-gradient-to-b from-slate-900/20 to-slate-950/20 border border-slate-900 rounded-xl overflow-hidden shadow-2xl">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-[#070d18] border-b border-slate-900 text-slate-500 uppercase tracking-wider font-semibold">
                    <th class="py-3.5 px-4">Nama Jenis Layanan</th>
                    <th class="py-3.5 px-4">Tarif Harga</th>
                    <th class="py-3.5 px-4">Alokasi Waktu</th>
                    <th class="py-3.5 px-4 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-900 text-slate-300">
                @foreach($layanan as $item)
                <tr class="hover:bg-slate-900/20 transition">
                    <td class="py-3 px-4 font-medium text-slate-200 text-sm">{{ $item->nama_layanan }}</td>
                    <td class="py-3 px-4 text-indigo-300 font-semibold">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="py-3 px-4 text-slate-400">{{ $item->durasi }} Menit</td>
                    <td class="py-3 px-4 flex justify-center items-center gap-2">
                        <button onclick="openEdit({{ $item->id }}, '{{ $item->nama_layanan }}', {{ $item->harga }}, {{ $item->durasi }})"
                            class="border border-slate-800 bg-slate-950 text-slate-300 hover:bg-slate-900 px-3 py-1 rounded text-[11px] font-semibold transition">
                            Ubah
                        </button>
                        
                        <form method="POST" action="{{ route('admin.layanan.destroy', $item->id) }}"
                            onsubmit="return confirm('Hapus produk layanan dari menu katalog?')">
                            @csrf
                            @method('DELETE')
                            <button class="border border-red-950 bg-red-950/20 text-red-400 hover:bg-red-950/50 px-3 py-1 rounded text-[11px] font-semibold transition">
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

<div id="modal-edit" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center hidden z-50">
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-xl shadow-2xl p-6 w-full max-w-sm text-left">
        <h2 class="font-serif text-lg text-white mb-1">Ubah Data Katalog</h2>
        <p class="text-[11px] text-slate-500 mb-4">Perbarui paket harga dan waktu layanan.</p>
        
        <form method="POST" id="form-edit" class="space-y-3 text-xs">
            @csrf
            @method('PATCH')
            <div>
                <label class="text-slate-500 block mb-1">Nama Layanan</label>
                <input type="text" name="nama_layanan" id="edit-nama" class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-slate-200 focus:outline-none" required>
            </div>
            <div>
                <label class="text-slate-500 block mb-1">Tarif Biaya (Rp)</label>
                <input type="number" name="harga" id="edit-harga" class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-slate-200 focus:outline-none" required>
            </div>
            <div>
                <label class="text-slate-500 block mb-1">Durasi Pengerjaan (Menit)</label>
                <input type="number" name="durasi" id="edit-durasi" class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-slate-200 focus:outline-none" required>
            </div>
            
            <div class="flex gap-2 text-xs font-bold uppercase tracking-wider pt-3">
                <button type="submit" class="flex-1 bg-indigo-100 hover:bg-white text-slate-950 py-2.5 rounded-lg transition">Simpan Perubahan</button>
                <button type="button" onclick="closeEdit()" class="flex-1 border border-slate-800 text-slate-400 hover:bg-slate-900 py-2.5 rounded-lg transition">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEdit(id, nama, harga, durasi) {
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-harga').value = harga;
        document.getElementById('edit-durasi').value = durasi;
        document.getElementById('form-edit').action = '/admin/layanan/' + id;
        document.getElementById('modal-edit').classList.remove('hidden');
    }
    function closeEdit() {
        document.getElementById('modal-edit').classList.add('hidden');
    }
</script>
@endsection