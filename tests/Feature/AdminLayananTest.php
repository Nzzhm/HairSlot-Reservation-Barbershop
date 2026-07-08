<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLayananTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tidak_bisa_akses_manajemen_layanan()
    {
        $response = $this->get(route('admin.layanan.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_dapat_melihat_daftar_layanan()
    {
        Layanan::factory()->count(3)->create();

        $response = $this->actingAsAdmin()->get(route('admin.layanan.index'));

        $response->assertOk();
        $response->assertViewHas('layanan', function ($layanan) {
            return $layanan->count() === 3;
        });
    }

    // UT-06
    public function test_admin_dapat_tambah_layanan()
    {
        $this->actingAsAdmin()
            ->post(route('admin.layanan.store'), [
                'nama_layanan' => 'Potong Rambut',
                'harga' => 25000,
                'durasi' => 30,
            ])->assertRedirect();

        $this->assertDatabaseHas('layanan', ['nama_layanan' => 'Potong Rambut']);
    }

    // UT-07
    public function test_validasi_gagal_jika_harga_negatif()
    {
        $response = $this->actingAsAdmin()
            ->post(route('admin.layanan.store'), [
                'nama_layanan' => 'Potong Rambut',
                'harga' => -5000,
                'durasi' => 30,
            ]);

        $response->assertSessionHasErrors('harga');
    }

    // UT-08
    public function test_validasi_gagal_jika_durasi_nol()
    {
        $response = $this->actingAsAdmin()
            ->post(route('admin.layanan.store'), [
                'nama_layanan' => 'Potong Rambut',
                'harga' => 25000,
                'durasi' => 0,
            ]);

        $response->assertSessionHasErrors('durasi');
    }

    // UT-09
    public function test_admin_dapat_update_layanan()
    {
        $layanan = Layanan::factory()->create(['nama_layanan' => 'Potong Biasa']);

        $this->actingAsAdmin()
            ->patch(route('admin.layanan.update', $layanan->id), [
                'nama_layanan' => 'Potong Premium',
                'harga' => 35000,
                'durasi' => 40,
            ])->assertRedirect();

        $this->assertDatabaseHas('layanan', [
            'id' => $layanan->id,
            'nama_layanan' => 'Potong Premium',
        ]);
    }

    // UT-10
    public function test_admin_dapat_hapus_layanan()
    {
        $layanan = Layanan::factory()->create();

        $this->actingAsAdmin()
            ->delete(route('admin.layanan.destroy', $layanan->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('layanan', ['id' => $layanan->id]);
    }

    // CATATAN: nonaktif sampai validasi "layanan dipakai antrean" diimplementasikan
    // di AdminController@layananDestroy(). Lihat catatan BB-15 di laporan.
    /*
    public function test_layanan_yang_dipakai_antrean_tidak_bisa_dihapus()
    {
        $layanan = Layanan::factory()->create();
        Antrean::factory()->create(['id_layanan' => $layanan->id]);

        $this->actingAsAdmin()->delete(route('admin.layanan.destroy', $layanan->id));

        $this->assertDatabaseHas('layanan', ['id' => $layanan->id]);
    }
    */
}