@extends('layouts.barber-admin')

@section('title', 'Kelola Barber - Admin Control')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <div>
        <h1 class="font-serif text-2xl text-white tracking-wide">Kelola Master Barber</h1>
        <p class="text-xs text-slate-500 mt-1">Konfigurasi hak nama staff penata rambut yang aktif bertugas.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
        
        <div class="bg-gradient-to-b from-slate-900/60 to-slate-950/60 border border-slate-800/80 rounded-xl p-5 shadow-xl">
            <h2 class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-3">Tambah Barber Baru</h2>
            <form method="POST" action="{{ route('admin.barber.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="nama" placeholder="Contoh: Alex Siregar"
                    class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-xs text-slate-300 focus:outline-none focus:ring-1 focus:ring-slate-700 focus:border-slate-600 placeholder:text-slate-600 transition" required>
                <button class="w-full bg-indigo-100 hover:bg-white text-slate-950 py-2 rounded-lg text-xs font-bold tracking-wider uppercase transition">
                    Simpan Staff
                </button>
            </form>
        </div>

        <div class="md:col-span-2 bg-gradient-to-b from-slate-900/20 to-slate-950/20 border border-slate-900 rounded-xl overflow-hidden shadow-2xl">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#070d18] border-b border-slate-900 text-slate-500 uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Nama Barber</th>
                        <th class="py-3 px-4">Ketersediaan</th>
                        <th class="py-3 px-4 text-center">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900 text-slate-300">
                    @foreach($barbers as $barber)
                    <tr class="hover:bg-slate-900/20 transition">
                        <td class="py-3.5 px-4 font-medium text-slate-200 text-sm">{{ $barber->nama }}</td>
                        <td class="py-3.5 px-4">
                            @if($barber->aktif)
                                <span class="text-[10px] font-semibold px-2 py-0.5 bg-emerald-950 text-emerald-400 border border-emerald-900 rounded-full">● Aktif</span>
                            @else
                                <span class="text-[10px] font-semibold px-2 py-0.5 bg-slate-950 text-slate-500 border border-slate-800 rounded-full">○ Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 flex justify-center items-center gap-2">
                            <form method="POST" action="{{ route('admin.barber.toggle', $barber->id) }}">
                                @csrf
                                @method('PATCH')
                                <button class="px-2.5 py-1 rounded text-[11px] font-semibold transition border
                                    {{ $barber->aktif ? 'border-amber-950 bg-amber-950/20 text-amber-400 hover:bg-amber-950/50' : 'border-emerald-950 bg-emerald-950/20 text-emerald-400 hover:bg-emerald-950/50' }}">
                                    {{ $barber->aktif ? 'Istirahatkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            <button onclick="openEdit({{ $barber->id }}, '{{ $barber->nama }}')"
                                class="border border-slate-800 bg-slate-950 text-slate-300 hover:bg-slate-900 px-2.5 py-1 rounded text-[11px] font-semibold transition">
                                Ubah
                            </button>

                            <form method="POST" action="{{ route('admin.barber.destroy', $barber->id) }}"
                                onsubmit="return confirm('Hapus berkas staf barber ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="border border-red-950 bg-red-950/20 text-red-400 hover:bg-red-950/50 px-2.5 py-1 rounded text-[11px] font-semibold transition">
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
</div>

<div id="modal-edit" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center hidden z-50">
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-xl shadow-2xl p-6 w-full max-w-sm text-left">
        <h2 class="font-serif text-lg text-white mb-1">Edit Profil Barber</h2>
        <p class="text-[11px] text-slate-500 mb-4">Ganti nama identitas penata rambut.</p>
        
        <form method="POST" id="form-edit" class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="text" name="nama" id="edit-nama"
                class="w-full bg-[#070d18] border border-slate-800 rounded-lg px-3 py-2 text-xs text-slate-200 focus:outline-none focus:ring-1 focus:ring-slate-700 focus:border-slate-600 transition" required>
            <div class="flex gap-2 text-xs font-bold uppercase tracking-wider">
                <button type="submit" class="flex-1 bg-indigo-100 hover:bg-white text-slate-950 py-2.5 rounded-lg transition">Simpan</button>
                <button type="button" onclick="closeEdit()" class="flex-1 border border-slate-800 text-slate-400 hover:bg-slate-900 py-2.5 rounded-lg transition">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEdit(id, nama) {
        document.getElementById('edit-nama').value = nama;
        document.getElementById('form-edit').action = '/admin/barber/' + id;
        document.getElementById('modal-edit').classList.remove('hidden');
    }
    function closeEdit() {
        document.getElementById('modal-edit').classList.add('hidden');
    }
</script>
@endsection