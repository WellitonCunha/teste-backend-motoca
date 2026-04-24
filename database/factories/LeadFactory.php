<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'          => $this->faker->name(),
            'email'         => $this->faker->unique()->safeEmail(),
            'phone'         => $this->faker->numerify('119########'),
            'vehicle_id'    => Vehicle::factory(),
            'message'       => $this->faker->optional()->sentence(),
        ];
    }
}
