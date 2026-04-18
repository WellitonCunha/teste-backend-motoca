<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            ['type' => 'car', 'brand' => 'Honda', 'model' => 'Civic', 'year' => 2026, 'price' => 266000, 'color' => 'Prata', 'mileage' => 15000],
            ['type' => 'car', 'brand' => 'Honda', 'model' => 'HR-V', 'year' => 2026, 'price' => 214000, 'color' => 'Preto', 'mileage' => 5000],
            ['type' => 'car', 'brand' => 'Honda', 'model' => 'City', 'year' => 2026, 'price' => 154000, 'color' => 'Branco', 'mileage' => 20000],
            ['type' => 'motorcycle', 'brand' => 'Honda', 'model' => 'XL 750 Transalp', 'year' => 2026, 'price' => 70000, 'color' => 'Branco', 'mileage' => 3000],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}