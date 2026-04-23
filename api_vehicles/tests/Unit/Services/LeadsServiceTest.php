<?php

use App\Models\Leads;
use App\Models\Vehicle;
use App\Services\LeadsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadsServiceTest extends TestCase {

    use RefreshDatabase;

    protected $LeadsService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->LeadsService = new LeadsService();
    }

    public function test_update_leads_success() {

        $vehicle = Vehicle::factory()->create();
        
        $lead = Leads::factory()->create([
            'id_vehicles' => $vehicle->id
        ]);
        
        $response = $this->putJson("/api/leads/{$lead->id}", [
            'name' => 'Nome Atualizado',
            'email' => 'atualizado@email.com',
            'phone' => '11988888888',
            'id_vehicles' => $vehicle->id
        ]);
        
        $response->assertStatus(200);

    }

    public function test_delete_leads_success() {

        $vehicle = Vehicle::factory()->create();
        
        $lead = Leads::factory()->create([
            'id_vehicles' => $vehicle->id
        ]);
        
        $response = $this->LeadsService->deleteLeads($lead->id);
        
        $this->assertEquals(200, $response->getData()->code);


    }

}