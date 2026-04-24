<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadRequest;
use App\Models\Lead;
use App\Models\Vehicle;

class LeadController extends Controller
{
    public function store(LeadRequest $request) {

        $lead =  Lead::create($request->validated());

        return response()->json([
            'message' => 'Lead created sucessfully',
            'data' => $lead
        ], 201);
    }

    public function index() {

        return response()->json([
            'message' => 'Leads retrieved sucessfully',
            'data' => Lead::with('vehicle')->paginate(10)
        ]);
    }

    public function indexByVehicle(Vehicle $vehicle) {
        
        return response()->json([
            'message' => 'Leads retrived sucessfully',
            'data' => $vehicle->leads()->paginate(10)
        ]);
    }
}
