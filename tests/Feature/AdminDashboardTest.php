<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tidak_bisa_akses_dashboard_admin()
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_dashboard()
    {
        $response = $this->actingAsAdmin()->get(route('admin.dashboard'));

        $response->assertOk();
    }

    public function test_dashboard_menampilkan_data_ringkasan_dengan_benar()
    {
        $layanan = Layanan::factory()->create();

        Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'menunggu']);
        Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'menunggu']);
        Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'sedang_dilayani']);
        Antrean::factory()->create(['id_layanan' => $layanan->id, 'status' => 'selesai']);

        $response = $this->actingAsAdmin()->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('total_antrean', 4);
        $response->assertViewHas('menunggu', 2);
        $response->assertViewHas('selesai', 1);
    }
}