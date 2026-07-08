<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Layanan;
use Illuminate\Http\Request;
use App\Models\Barber;

class AdminController extends Controller
{
    // ================================
    // DASHBOARD
    // ================================
    public function dashboard()
    {
        $total_antrean   = Antrean::whereDate('created_at', today())->count();
        $sedang_dilayani = Antrean::with('layanan')
            ->whereIn('status', ['sedang_dilayani', 'finishing'])
            ->orderBy('nomor_antrean')
            ->get();
        $menunggu        = Antrean::where('status', 'menunggu')->count();
        $selesai         = Antrean::where('status', 'selesai')->count();
        $barbers         = Barber::all();

        return view('admin.dashboard', compact(
            'total_antrean', 'sedang_dilayani', 'menunggu', 'selesai', 'barbers'
        ));
    }

    // ================================
    // ANTREAN
    // ================================
    public function antreanIndex()
    {
        $antrean = Antrean::with('layanan')
            ->whereDate('created_at', today())
            ->orderBy('nomor_antrean')
            ->get();

        return view('admin.antrean', compact('antrean'));
    }

    public function antreanUpdateStatus(Request $request, Antrean $antrean)
{
    $request->validate([
        'status' => 'required|in:menunggu,sedang_dilayani,finishing,selesai',
    ]);

    $antrean->update(['status' => $request->status]);
    return back()->with('success', 'Status antrean berhasil diupdate.');
}

    public function antreanDestroy(Antrean $antrean)
    {
        $antrean->delete();
        return back()->with('success', 'Antrean berhasil dihapus.');
    }

    // ================================
    // LAYANAN
    // ================================
    public function layananIndex()
    {
        $layanan = Layanan::all();
        return view('admin.layanan', compact('layanan'));
    }

    public function layananStore(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:50',
            'harga'        => 'required|numeric|min:0',
            'durasi'       => 'required|integer|min:1',
        ]);

        Layanan::create($request->all());
        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function layananUpdate(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:50',
            'harga'        => 'required|numeric|min:0',
            'durasi'       => 'required|integer|min:1',
        ]);

        $layanan->update($request->all());
        return back()->with('success', 'Layanan berhasil diupdate.');
    }

    public function layananDestroy(Layanan $layanan)
    {
        $layanan->delete();
        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    // ================================
// BARBER
// ================================
public function barberIndex()
{
    $barbers = Barber::all();
    return view('admin.barber', compact('barbers'));
}

public function barberStore(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:50',
    ]);

    Barber::create([
        'nama'  => $request->nama,
        'aktif' => true,
    ]);

    return back()->with('success', 'Barber berhasil ditambahkan.');
}

public function barberUpdate(Request $request, Barber $barber)
{
    $request->validate([
        'nama' => 'required|string|max:50',
    ]);

    $barber->update(['nama' => $request->nama]);
    return back()->with('success', 'Nama barber berhasil diupdate.');
}

public function barberToggle(Barber $barber)
{
    $barber->update(['aktif' => !$barber->aktif]);
    return back()->with('success', 'Status barber berhasil diubah.');
}

public function barberDestroy(Barber $barber)
{
    $barber->delete();
    return back()->with('success', 'Barber berhasil dihapus.');
}
}