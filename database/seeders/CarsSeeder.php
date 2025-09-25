<?php

namespace Database\Seeders;

use App\Models\car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear 20 carros usando el factory
        car::factory(20)->create();
    }
}

