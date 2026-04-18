<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query();

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        if ($request->brand) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }

        return response()->json($query->withCount('leads')->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:car,motorcycle',
            'brand' => 'sometimes|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0.01',
            'color' => 'required|string|max:100',
            'mileage' => 'required|integer|min:0'
        ]);

        $vehicle = Vehicle::create($validated);

        return response()->json($vehicle, 201);
    }

    public function show($id)
    {
        $vehicle = Vehicle::find($id);
        
        if (!$vehicle) {
            return response()->json([
                'message' => 'Veículo não encontrado'
            ], 404);
        }
        
        $vehicle->loadCount('leads');
        
        return response()->json($vehicle);
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::find($id);
        
        if (!$vehicle) {
            return response()->json([
                'message' => 'Veículo não encontrado'
            ], 404);
        }
        
        $validated = $request->validate([
            'type' => 'sometimes|in:car,motorcycle',
            'brand' => 'sometimes|string|max:255',
            'model' => 'sometimes|string|max:255',
            'year' => 'sometimes|integer|min:2000|max:' . (date('Y') + 1),
            'price' => 'sometimes|numeric|min:0.01',
            'color' => 'sometimes|string|max:100',
            'mileage' => 'sometimes|integer|min:0'
        ]);

        $vehicle->update($validated);

        return response()->json($vehicle);
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::find($id);
        
        if (!$vehicle) {
            return response()->json([
                'message' => 'Veículo não encontrado'
            ], 404);
        }
        
        $vehicle->delete();
        
        return response()->json(['message' => 'Veículo deletado com sucesso']);
    }
}