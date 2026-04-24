<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type'      => $this->faker->randomElement(['car', 'motorcycle']),
            'brand'     => $this->faker->randomElement(['Honda', 'Toyota', 'Yamaha', 'Volkswagen']),
            'model'     => $this->faker->word(),
            'year'      => $this->faker->numberBetween(2000, 2024),
            'price'     => $this->faker->randomFloat(2, 10000, 300000),
            'color'     => $this->faker->colorName(),
            'mileage'   => $this->faker->numberBetween(0, 100000),
        ];
    }
}
