<?php

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leads = [
            ['name' => 'João Silva', 'email' => 'joao@email.com', 'phone' => '11999991111', 'vehicle_id' => 1, 'message' => 'Tenho interesse no veículo.'],
            ['name' => 'Maria Santos', 'email' => 'maria@email.com', 'phone' => '11999992222', 'vehicle_id' => 1, 'message' => 'Qual o prazo de entrega?'],
            ['name' => 'Carlos Oliveira', 'email' => 'carlos@email.com', 'phone' => '11999993333', 'vehicle_id' => 2, 'message' => null],
            ['name' => 'Ana Costa', 'email' => 'ana@email.com', 'phone' => '11999994444', 'vehicle_id' => 3, 'message' => 'Ainda disponível?'],
            ['name' => 'Pedro Lima', 'email' => 'pedro@email.com', 'phone' => '11999995555', 'vehicle_id' => 4, 'message' => 'Aceita troca?'],
        ];

        foreach ($leads as $lead) {
            Lead::create($lead);
        }
    }
}
