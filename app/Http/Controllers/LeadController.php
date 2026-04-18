<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Vehicle;

class LeadController extends Controller
{
    public function index()
    {
        return response()->json(Lead::with('vehicle')->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'vehicle_id' => 'required|exists:vehicles,id',
            'message' => 'nullable|string'
        ]);

        $lead = Lead::create($validated);

        return response()->json($lead, 201);
    }

    public function vehicleLeads($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        return response()->json($vehicle->leads()->latest()->paginate(10));
    }
}