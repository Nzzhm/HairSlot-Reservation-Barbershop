<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Barber;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AntreanTest extends TestCase
{
    use RefreshDatabase;

    // ============================
    // index() - Halaman Utama / Status Antrean
    // ============================

    // WB-01: status 'sedang_dilayani' dan 'finishing' digabung dalam satu daftar
    public function test_index_menggabungkan_status_sedang_dilayani_dan_finishing()
    {
        $layanan = Layanan::factory()->create();
        Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'sedang_dilayani']);
        Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'finishing']);
        Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'selesai']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('sedang_dilayani', function ($collection) {
            return $collection->count() === 2;
        });
    }

    // WB-02: pagination data 'menunggu' (5 data per halaman)
    public function test_index_memaginasi_antrean_menunggu_lima_per_halaman()
    {
        $layanan = Layanan::factory()->create();
        Antrean::factory()->count(8)->create([
            'id_layanan' => $layanan->id,
            'status' => 'menunggu',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('menunggu', function ($paginator) {
            return $paginator->count() === 5 && $paginator->total() === 8;
        });
    }

    // WB-03: barbers_aktif > 0 AND estimasi_tunggu > 0 -> dibagi & ceil
    public function test_estimasi_tunggu_dibagi_jumlah_barber_aktif()
    {
        $layanan = Layanan::factory()->create(['durasi' => 30]);
        Antrean::factory()->count(3)->create([
            'id_layanan' => $layanan->id,
            'status' => 'menunggu',
        ]);
        Barber::factory()->count(2)->create(['aktif' => true]);

        $response = $this->get(route('home'));

        // total durasi = 90, dibagi 2 barber = 45
        $response->assertViewHas('estimasi_tunggu', 45);
    }

    // WB-04: barbers_aktif = 0 -> kondisi AND bernilai false, estimasi tidak dibagi
    public function test_estimasi_tunggu_tidak_dibagi_jika_tidak_ada_barber_aktif()
    {
        $layanan = Layanan::factory()->create(['durasi' => 30]);
        Antrean::factory()->count(2)->create([
            'id_layanan' => $layanan->id,
            'status' => 'menunggu',
        ]);
        // tidak ada barber aktif sama sekali

        $response = $this->get(route('home'));

        $response->assertViewHas('estimasi_tunggu', 60);
    }

    // WB-05: tidak ada antrean menunggu -> estimasi tetap 0 (tidak ada divide by zero)
    public function test_estimasi_tunggu_nol_jika_tidak_ada_antrean_menunggu()
    {
        Barber::factory()->create(['aktif' => true]);

        $response = $this->get(route('home'));

        $response->assertViewHas('estimasi_tunggu', 0);
    }

    // WB-06: antrean dengan relasi layanan tidak valid tidak menyebabkan error (?? 0)
    // public function test_index_tidak_error_jika_antrean_punya_layanan_tidak_valid()
    // {
    //     Antrean::factory()->create([
    //         'id_layanan' => 9999, // sengaja tidak ada di tabel layanan
    //         'status' => 'menunggu',
    //     ]);

    //     $response = $this->get(route('home'));

    //     $response->assertOk();
    // }

    // ============================
    // create() - Form ambil antrean
    // ============================

    public function test_halaman_create_menampilkan_daftar_layanan()
    {
        Layanan::factory()->count(3)->create();

        $response = $this->get(route('antrean.create'));

        $response->assertOk();
        $response->assertViewHas('layanan', function ($layanan) {
            return $layanan->count() === 3;
        });
    }

    // ============================
    // store() - Daftar antrean baru
    // ============================

    // UT-01
    public function test_pelanggan_dapat_mendaftar_antrean_valid()
    {
        $layanan = Layanan::factory()->create();

        $response = $this->post(route('antrean.store'), [
            'nama_pelanggan' => 'Budi Santoso',
            'id_layanan' => $layanan->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('antrean', [
            'nama_pelanggan' => 'Budi Santoso',
            'status' => 'menunggu',
            'nomor_antrean' => 1,
        ]);
    }

    // UT-02 / WB-08, WB-09: nomor antrean auto-increment
    public function test_nomor_antrean_auto_increment()
    {
        $layanan = Layanan::factory()->create();

        $this->post(route('antrean.store'), [
            'nama_pelanggan' => 'Andi',
            'id_layanan' => $layanan->id,
        ]);
        $this->post(route('antrean.store'), [
            'nama_pelanggan' => 'Budi',
            'id_layanan' => $layanan->id,
        ]);

        $this->assertDatabaseHas('antrean', ['nama_pelanggan' => 'Andi', 'nomor_antrean' => 1]);
        $this->assertDatabaseHas('antrean', ['nama_pelanggan' => 'Budi', 'nomor_antrean' => 2]);
    }

    // WB-11: nomor antrean reset di hari berikutnya (whereDate('created_at', today()))
    public function test_nomor_antrean_reset_setiap_hari()
    {
        $layanan = Layanan::factory()->create();

        Carbon::setTestNow('2026-06-17 10:00:00');
        $this->post(route('antrean.store'), [
            'nama_pelanggan' => 'Kemarin',
            'id_layanan' => $layanan->id,
        ]);

        Carbon::setTestNow('2026-06-18 09:00:00');
        $this->post(route('antrean.store'), [
            'nama_pelanggan' => 'HariIni',
            'id_layanan' => $layanan->id,
        ]);

        $this->assertDatabaseHas('antrean', ['nama_pelanggan' => 'Kemarin', 'nomor_antrean' => 1]);
        $this->assertDatabaseHas('antrean', ['nama_pelanggan' => 'HariIni', 'nomor_antrean' => 1]);

        Carbon::setTestNow();
    }

    // UT-03
    public function test_validasi_gagal_jika_nama_kosong()
    {
        $layanan = Layanan::factory()->create();

        $response = $this->post(route('antrean.store'), [
            'nama_pelanggan' => '',
            'id_layanan' => $layanan->id,
        ]);

        $response->assertSessionHasErrors('nama_pelanggan');
    }

    public function test_validasi_gagal_jika_id_layanan_tidak_ada()
    {
        $response = $this->post(route('antrean.store'), [
            'nama_pelanggan' => 'Budi',
            'id_layanan' => 9999,
        ]);

        $response->assertSessionHasErrors('id_layanan');
    }

    // ============================
    // struk() - Halaman nomor antrean
    // ============================

    // WB-12: sisa_antrean hanya menghitung status 'menunggu' dengan nomor lebih kecil
    public function test_struk_menghitung_sisa_antrean_dengan_benar()
    {
        $layanan = Layanan::factory()->create();

        Antrean::factory()->create(['id_layanan' => $layanan->id, 'nomor_antrean' => 1, 'status' => 'menunggu']);
        Antrean::factory()->create(['id_layanan' => $layanan->id, 'nomor_antrean' => 2, 'status' => 'selesai']);
        $antreanSaya = Antrean::factory()->create(['id_layanan' => $layanan->id, 'nomor_antrean' => 3, 'status' => 'menunggu']);

        $response = $this->get(route('antrean.struk', $antreanSaya->id));

        $response->assertOk();
        // hanya nomor 1 yang dihitung (status menunggu), nomor 2 (selesai) tidak dihitung
        $response->assertViewHas('sisa_antrean', 1);
    }
}