<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AktorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_aktor' => fake()->name(),
            'tanggal_lahir' => fake()->date(),
            'negara' => fake()->country(),
            'jenis_kelamin' => fake()->randomElement([
                'Laki-laki',
                'Perempuan'
            ]),
            'biografi' => fake()->paragraph(),
        ];
    }
}
