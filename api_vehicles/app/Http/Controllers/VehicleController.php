<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleRequest;
use Illuminate\Http\Request;
use App\Services\VehicleService;

class VehicleController extends Controller
{
    protected $vehicleService;

    public function __construct(VehicleService $vehicleService)
    {
        $this->vehicleService = $vehicleService;
    }
    
    public function index()
    {
        $response = $this->vehicleService->getAll();

        return response()->json([$response], $response->status());
        
    }
    
    public function store(VehicleRequest $request)
    {
        $response = $this->vehicleService->registerVehicle($request);

        return response()->json([$response], $response->status());
    }
    
    public function show(string $id)
    {
        $response = $this->vehicleService->findVehicle($id);

        return response()->json([$response], $response->status());

    }

    public function update(VehicleRequest $request, string $id)
    {
        $response = $this->vehicleService->updateVehicle($request, $id);

        return response()->json([$response], $response->status());
    }

    public function destroy(string $id)
    {
        $response = $this->vehicleService->deleteVehicle($id);

        return response()->json([$response], $response->status());
    }
}
