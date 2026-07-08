<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminAntreanTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tidak_bisa_akses_manajemen_antrean()
    {
        $response = $this->get(route('admin.antrean.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_dapat_melihat_daftar_antrean_hari_ini()
    {
        $layanan = Layanan::factory()->create();
        Antrean::factory()->count(3)->create(['id_layanan' => $layanan->id]);

        $response = $this->actingAsAdmin()->get(route('admin.antrean.index'));

        $response->assertOk();
        $response->assertViewHas('antrean', function ($antrean) {
            return $antrean->count() === 3;
        });
    }

    // WB: antreanIndex() di-scope whereDate('created_at', today()) -> data kemarin tidak ikut tampil
    public function test_antrean_kemarin_tidak_ikut_ditampilkan_hari_ini()
    {
        $layanan = Layanan::factory()->create();

        Carbon::setTestNow('2026-06-17 10:00:00');
        Antrean::factory()->create(['id_layanan' => $layanan->id]);

        Carbon::setTestNow('2026-06-18 09:00:00');
        Antrean::factory()->create(['id_layanan' => $layanan->id]);

        $response = $this->actingAsAdmin()->get(route('admin.antrean.index'));

        $response->assertViewHas('antrean', function ($antrean) {
            return $antrean->count() === 1;
        });

        Carbon::setTestNow();
    }

    // BB-08/BB-09: update status valid
    public function test_admin_dapat_update_status_antrean_valid()
    {
        $layanan = Layanan::factory()->create();
        $antrean = Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'menunggu']);

        $this->actingAsAdmin()
            ->patch(route('admin.antrean.updateStatus', $antrean->id), [
                'status' => 'sedang_dilayani',
            ])->assertRedirect();

        $this->assertDatabaseHas('antrean', [
            'id' => $antrean->id,
            'status' => 'sedang_dilayani',
        ]);
    }

    // BB-10: status di luar enum ditolak
    public function test_validasi_gagal_jika_status_tidak_valid()
    {
        $layanan = Layanan::factory()->create();
        $antrean = Antrean::factory()->create(['id_layanan' => $layanan->id]);

        $response = $this->actingAsAdmin()
            ->patch(route('admin.antrean.updateStatus', $antrean->id), [
                'status' => 'dibatalkan',
            ]);

        $response->assertSessionHasErrors('status');
    }

    // BB-11: status kosong ditolak
    public function test_validasi_gagal_jika_status_kosong()
    {
        $layanan = Layanan::factory()->create();
        $antrean = Antrean::factory()->create(['id_layanan' => $layanan->id]);

        $response = $this->actingAsAdmin()
            ->patch(route('admin.antrean.updateStatus', $antrean->id), [
                'status' => '',
            ]);

        $response->assertSessionHasErrors('status');
    }

    public function test_admin_dapat_hapus_antrean()
    {
        $layanan = Layanan::factory()->create();
        $antrean = Antrean::factory()->create(['id_layanan' => $layanan->id]);

        $this->actingAsAdmin()
            ->delete(route('admin.antrean.destroy', $antrean->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('antrean', ['id' => $antrean->id]);
    }
}