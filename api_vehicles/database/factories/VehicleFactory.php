<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VehiclesFactory>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['car', 'motorcycle']),
            'brand' => $this->faker->randomElement(['Toyota', 'Honda', 'Ford', 'Volkswagen', 'BMW']),
            'model' => $this->faker->randomElement(['Civic', 'Corolla', 'Fusion', 'Golf', '320i']),
            'year' => $this->faker->year($max = 'now'),
            'price' => $this->faker->randomFloat(2, 20000, 150000),
            'color' => $this->faker->safeColorName,
            'mileage' => $this->faker->numberBetween(0, 100000),
        ];
    }
}
