<?php

namespace Database\Factories;

use App\Models\car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Maintenance>
 */
class MaintenanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $maintenanceTypes = [
            'Cambio de aceite',
            'Revisión general',
            'Cambio de frenos',
            'Alineación y balanceo',
            'Cambio de llantas',
            'Revisión de motor',
            'Cambio de filtros',
            'Revisión eléctrica',
            'Cambio de batería',
            'Limpieza de inyectores'
        ];

        $mechanicNames = [
            'Carlos Rodríguez',
            'Ana García',
            'Miguel López',
            'Sofia Martínez',
            'Roberto Silva',
            'Elena Vargas',
            'Diego Morales',
            'Carmen Ruiz'
        ];

        return [
            'car_id' => function () {
                // Obtiene un ID de carro existente aleatoriamente
                return car::inRandomOrder()->first()?->id ?? car::factory()->create()->id;
            },
            'maintenance_type' => $this->faker->randomElement($maintenanceTypes),
            'maintenance_description' => $this->faker->sentence(10),
            'maintenance_cost' => $this->faker->randomFloat(2, 50, 2000),
            'maintenance_date' => $this->faker->dateTimeBetween('-1 year', '+1 month'),
            'is_completed' => $this->faker->boolean(70), // 70% completados
            'mechanic_name' => $this->faker->randomElement($mechanicNames),
            'next_maintenance_km' => $this->faker->numberBetween(5000, 15000),
        ];
    }
}