<?php

namespace Database\Factories;

use App\Models\Aktor;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'aktor_id' => Aktor::factory(),
            'judul_film' => fake()->sentence(3),
            'nama_karakter' => fake()->name(),
            'jenis_peran' => fake()->randomElement([
                'Utama',
                'Pendukung'
            ]),
            'tahun_film' => fake()->numberBetween(2000, 2026),
            'bayaran' => fake()->numberBetween(
                1000000,
                100000000
            ),
            'durasi_kontrak' => fake()->numberBetween(1, 12) . ' bulan',
            'status' => fake()->randomElement([
                'Aktif',
                'Selesai'
            ]),
        ];
    }
}
