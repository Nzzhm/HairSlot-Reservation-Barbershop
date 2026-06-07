<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Layanan;
use App\Models\Barber;
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    public function index()
    {
        // 1. Ambil yang berstatus 'sedang_dilayani' DAN 'finishing' masuk ke dalam satu daftar yang sama
        $sedang_dilayani = Antrean::with(['layanan', 'barber'])
            ->whereIn('status', ['sedang_dilayani', 'finishing'])
            ->orderBy('nomor_antrean')
            ->get();

        // 2. Tambahkan PAGINATION untuk yang berstatus 'menunggu' (Contoh: 5 data per halaman)
        $menunggu = Antrean::with('layanan')
            ->where('status', 'menunggu')
            ->orderBy('nomor_antrean')
            ->paginate(5); // Menggunakan paginate(), bukan get() lagi

        $barbers_aktif = Barber::where('aktif', true)->get();

        // 3. Hitung estimasi waktu tunggu berdasarkan semua yang mengantre
        $estimasi_tunggu = 0;
        // Karena $menunggu sekarang berupa objek LengthAwarePaginator, kita gunakan ->total() atau looping dari antrean menunggu global jika ingin presisi, 
        // namun untuk antrean saat ini kita akumulasikan yang ada di halaman aktif atau totalnya:
        foreach (Antrean::where('status', 'menunggu')->get() as $item) {
            $estimasi_tunggu += $item->layanan->durasi ?? 0;
        }
        
        if ($barbers_aktif->count() > 0 && $estimasi_tunggu > 0) {
            $estimasi_tunggu = ceil($estimasi_tunggu / $barbers_aktif->count());
        }

        return view('home', compact('sedang_dilayani', 'menunggu', 'barbers_aktif', 'estimasi_tunggu'));
    }

    public function create()
    {
        $layanan = Layanan::all();
        return view('antrean-create', compact('layanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'id_layanan'     => 'required|exists:layanan,id',
        ]);

        $nomor_terakhir = Antrean::whereDate('created_at', today())->max('nomor_antrean');
        $nomor_baru = ($nomor_terakhir ?? 0) + 1;

        $antrean = Antrean::create([
            'nomor_antrean'  => $nomor_baru,
            'nama_pelanggan' => $request->nama_pelanggan,
            'id_layanan'     => $request->id_layanan,
            'status'         => 'menunggu',
        ]);

        // Redirect ke halaman struk
        return redirect()->route('antrean.struk', $antrean->id);
    }

    public function struk(Antrean $antrean)
    {
        $sisa_antrean = Antrean::where('nomor_antrean', '<', $antrean->nomor_antrean)
            ->whereIn('status', ['menunggu'])
            ->count();

        return view('struk', compact('antrean', 'sisa_antrean'));
    }
}