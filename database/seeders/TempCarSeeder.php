<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;

class TempCarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Car::factory()->count(5)->create();
        $this->command->info('TempCarSeeder: created 5 cars');
    }
}
