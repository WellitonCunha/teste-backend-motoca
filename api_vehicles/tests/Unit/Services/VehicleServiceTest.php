<?php

use App\Models\Vehicle;
use App\Services\VehicleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleServiceTest extends TestCase {

    use RefreshDatabase;

    protected $vehicleService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->vehicleService = new VehicleService();
    }

    public function test_return_all_vehicles_success() {

        Vehicle::factory()->count(3)->create();

        $response = $this->vehicleService->getAll();

        $this->assertEquals(200, $response->getData()->code);
        $this->assertEquals('success', $response->getData()->status);
        $this->assertCount(3, $response->getData()->data);

    }

    public function test_return_all_vehicles_failure() {

        $response = $this->vehicleService->getAll();

        $this->assertEquals(404, $response->getData()->code);
        $this->assertEquals('Sem veículos cadastrados', $response->getData()->message);

    }

    public function test_find_vehicles_success() {

        $vehicle = Vehicle::factory()->count(1)->create();

        $response = $this->vehicleService->findVehicle($vehicle->first()->id);

        $this->assertEquals(200, $response->getData()->code);

    }

    public function test_find_vehicles_id_invalid() {

       
        $response = $this->vehicleService->findVehicle(999);

        $this->assertEquals(404, $response->getData()->code);

    }

    public function test_register_vehicles_success() {

        //faz mo mock
        $request = \Mockery::mock(\App\Http\Requests\VehicleRequest::class);
        //diz pra ele que toda validação é pra retornar true
        $request->shouldReceive('validated')->andReturn(true);
        $request->shouldReceive('all')->andReturn([
            'type' => 'car',
            'brand' => 'Chevrolet',
            'model' => 'Onix',
            'year' => 2022,
            'price' => 75000,
            'color' => 'Prata',
            'mileage' => 20000
        ]);
        
        $response = $this->vehicleService->registerVehicle($request);
        
        $this->assertEquals(201, $response->getData()->code);

    }

}