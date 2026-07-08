<?php

namespace Tests\Feature;

use App\Models\Barber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBarberTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tidak_bisa_akses_manajemen_barber()
    {
        $response = $this->get(route('admin.barber.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_dapat_melihat_daftar_barber()
    {
        Barber::factory()->count(2)->create();

        $response = $this->actingAsAdmin()->get(route('admin.barber.index'));

        $response->assertOk();
        $response->assertViewHas('barbers', function ($barbers) {
            return $barbers->count() === 2;
        });
    }

    // UT-11
    public function test_barber_baru_otomatis_aktif()
    {
        $this->actingAsAdmin()
            ->post(route('admin.barber.store'), [
                'nama' => 'Andi',
            ])->assertRedirect();

        $this->assertDatabaseHas('barbers', [
            'nama' => 'Andi',
            'aktif' => true,
        ]);
    }

    public function test_validasi_gagal_jika_nama_barber_kosong()
    {
        $response = $this->actingAsAdmin()
            ->post(route('admin.barber.store'), [
                'nama' => '',
            ]);

        $response->assertSessionHasErrors('nama');
    }

    public function test_admin_dapat_update_nama_barber()
    {
        $barber = Barber::factory()->create(['nama' => 'Andi Lama']);

        $this->actingAsAdmin()
            ->patch(route('admin.barber.update', $barber->id), [
                'nama' => 'Andi Baru',
            ])->assertRedirect();

        $this->assertDatabaseHas('barbers', [
            'id' => $barber->id,
            'nama' => 'Andi Baru',
        ]);
    }

    // UT-12
    public function test_toggle_barber_aktif_menjadi_nonaktif()
    {
        $barber = Barber::factory()->create(['aktif' => true]);

        $this->actingAsAdmin()->patch(route('admin.barber.toggle', $barber->id));

        $this->assertDatabaseHas('barbers', ['id' => $barber->id, 'aktif' => false]);
    }

    // UT-13
    public function test_toggle_barber_nonaktif_menjadi_aktif()
    {
        $barber = Barber::factory()->create(['aktif' => false]);

        $this->actingAsAdmin()->patch(route('admin.barber.toggle', $barber->id));

        $this->assertDatabaseHas('barbers', ['id' => $barber->id, 'aktif' => true]);
    }

    public function test_admin_dapat_hapus_barber()
    {
        $barber = Barber::factory()->create();

        $this->actingAsAdmin()
            ->delete(route('admin.barber.destroy', $barber->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('barbers', ['id' => $barber->id]);
    }
}