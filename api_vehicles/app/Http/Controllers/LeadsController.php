<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadsRequest;
use App\Services\LeadsService;

class LeadsController extends Controller
{
    protected $leadsService;

    public function __construct(LeadsService $leadsService)
    {
        $this->leadsService = $leadsService;
    }
    
    public function index()
    {
        $response = $this->leadsService->getAll();

        return response()->json([$response], $response->status());
        
    }
    
    public function store(LeadsRequest $request)
    {
        $response = $this->leadsService->registerLeads($request);

        return response()->json([$response], $response->status());
    }
    
    public function show(string $id)
    {
        $response = $this->leadsService->findLeads($id);

        return response()->json([$response], $response->status());

    }

    public function update(LeadsRequest $request, string $id)
    {
        $response = $this->leadsService->updateLeads($request, $id);

        return response()->json([$response], $response->status());
    }

    public function destroy(string $id)
    {
        $response = $this->leadsService->deleteLeads($id);

        return response()->json([$response], $response->status());
    }
}
