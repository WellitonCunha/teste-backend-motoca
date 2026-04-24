<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $mostRequested = Lead::select('vehicle_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('vehicle_id')
            ->orderByDesc('total')
            ->with('vehicle')
            ->first();

        return response()->json([
            'total_vehicles'         => Vehicle::count(),
            'total_leads'            => Lead::count(),
            'most_requested_vehicle' => $mostRequested 
                ? $mostRequested->vehicle->brand . ' ' . $mostRequested->vehicle->model
                : null,
        ]);
    }
}
