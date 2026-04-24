<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            ['type' => 'car', 'brand' => 'Honda', 'model' => 'Civic', 'year' => 2022, 'price' => 120000, 'color' => 'Preto', 'mileage' => 15000],
            ['type' => 'car', 'brand' => 'Toyota', 'model' => 'Corolla', 'year' => 2021, 'price' => 115000, 'color' => 'Branco', 'mileage' => 20000],
            ['type' => 'car', 'brand' => 'Volkswagen', 'model' => 'Golf', 'year' => 2023, 'price' => 135000, 'color' => 'Prata', 'mileage' => 5000],
            ['type' => 'motorcycle', 'brand' => 'Honda', 'model' => 'CB 500', 'year' => 2022, 'price' => 35000, 'color' => 'Vermelho', 'mileage' => 8000],
            ['type' => 'motorcycle', 'brand' => 'Yamaha', 'model' => 'MT-07', 'year' => 2023, 'price' => 45000, 'color' => 'Azul', 'mileage' => 3000],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
