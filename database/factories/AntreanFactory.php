<?php

namespace Database\Factories;

use App\Models\Layanan;
use Illuminate\Database\Eloquent\Factories\Factory;

class AntreanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nomor_antrean' => $this->faker->unique()->numberBetween(1, 1000),
            'nama_pelanggan' => $this->faker->name(),
            'id_layanan' => Layanan::factory(),
            'status' => 'menunggu',
        ];
    }
}