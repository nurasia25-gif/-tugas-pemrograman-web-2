<?php

namespace Database\Seeders;

use App\Models\Aktor;
use Illuminate\Database\Seeder;

class AktorSeeder extends Seeder
{
    public function run(): void
    {
        Aktor::factory(5)->create();
    }
}
