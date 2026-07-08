<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LayananFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_layanan' => $this->faker->randomElement([
                "Gentleman's Cut", 'Beard Trim', 'Luxury Shave', 'Head Massage',
            ]),
            'harga' => $this->faker->numberBetween(15000, 50000),
            'durasi' => $this->faker->numberBetween(15, 60),
        ];
    }
}