<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        //para mi ejercicio se generan dos arrays para que devuelvan nombres de carros modelos y colores

        $brands = ['Toyota', 'Honda', 'Ford', 'Chevrolet', 'Nissan', 'BMW', 'Mercedes-Benz', 'Audi', 'Volkswagen', 'Hyundai'];
        $models = ['Sedan', 'SUV', 'Hatchback', 'Coupe', 'Pickup', 'Convertible', 'Wagon', 'Crossover'];
        $colors = ['Blanco', 'Negro', 'Plata', 'Gris', 'Azul', 'Rojo', 'Dorado', 'Verde', 'Café', 'Beige'];

        return [
            'brand' => $this->faker->randomElement($brands),
            'model' => $this->faker->randomElement($models) . ' ' . $this->faker->bothify('##??'),
            'year' => $this->faker->numberBetween(2018, 2025),
            'color' => $this->faker->randomElement($colors),
            'price' => $this->faker->randomFloat(2, 15000, 120000),
            'is_available' => $this->faker->boolean(80), // 80% de probabilidad de estar disponible
        ];
    }
}
