<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Lead;

class DashboardController extends Controller
{
    public function index()
    {

        //Contar o total de veículos e leads
        $totalVehicles = Vehicle::count();
        $totalLeads = Lead::count();

        $mostRequestedVehicle = Vehicle::withCount('leads')
            ->orderBy('leads_count', 'desc')
            ->first();

        return response()->json([
            'total_vehicles' => $totalVehicles,
            'total_leads' => $totalLeads,
            'most_requested_vehicle' => $mostRequestedVehicle
                ? $mostRequestedVehicle->brand . ' ' . $mostRequestedVehicle->model
                : 'Nenhum veículo com leads'
        ]);
    }
}
