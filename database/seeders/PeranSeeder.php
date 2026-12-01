<?php

namespace Database\Seeders;

use App\Models\Aktor;
use App\Models\Peran;
use Illuminate\Database\Seeder;

class PeranSeeder extends Seeder
{
    public function run(): void
    {
        Aktor::all()->each(function ($aktor) {
            Peran::factory(2)->create([
                'aktor_id' => $aktor->id
            ]);
        });
    }
}
