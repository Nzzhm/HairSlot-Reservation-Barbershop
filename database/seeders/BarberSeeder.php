<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barber;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        $barbers = [
            ['nama' => 'Ahmad Fauzi',  'aktif' => true],
            ['nama' => 'Yanto Barber', 'aktif' => true],
            ['nama' => 'Dedi Setiadi', 'aktif' => false],
        ];

        foreach ($barbers as $barber) {
            Barber::create($barber);
        }
    }
}