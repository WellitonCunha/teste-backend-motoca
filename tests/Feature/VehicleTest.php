<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class VehicleTest extends TestCase
{
    use RefreshDatabase;

    private function  authenticate(): string
    {
        $user = User::factory()->create();
        return $user->createToken('api-token')->plainTextToken;
    }

    public function test_can_list_vehicles(): void
    {
        Vehicle::factory()->count(3)->create();

        $response = $this->getJson('/api/vehicles');

        $response->assertStatus(200)->assertJsonStructure([
            'message',
            'data' => ['data']
        ]);
    }


    public function test_can_create_vehicle_when_authenticated(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/vehicles', [
            'type'    => 'car',
            'brand'   => 'Honda',
            'model'   => 'Civic',
            'year'    => 2022,
            'price'   => 120000,
            'color'   => 'Preto',
            'mileage' => 15000,
        ]);

        $response->assertStatus(201)->assertJsonStructure([
            'message',
            'data' 
        ]);
    }

    public function test_cannot_create_vehicle_when_unauthenticated(): void
    {
        $response = $this->postJson('/api/vehicles', [
            'type'    => 'car',
            'model'   => 'Civic',
            'year'    => 2022,
            'price'   => 120000,
            'color'   => 'Preto',
            'mileage' => 15000,
        ]);

        $response->assertStatus(401);
    }

    public function test_cannot_create_vehicle_with_invalid_type(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/vehicles', [
            'type'    => 'truck',
            'model'   => 'Civic',
            'year'    => 2022,
            'price'   => 120000,
            'color'   => 'Preto',
            'mileage' => 15000,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['type']);

    }

    public function  test_cannot_create_vehicle_without_model(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/vehicles', [
            'type'    => 'car',
            'year'    => 2022,
            'price'   => 120000,
            'color'   => 'Preto',
            'mileage' => 15000,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['model']);
    }

    public function test_cannot_create_vehicle_with_year_below_2000(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/vehicles', [
            'type'    => 'car',
            'model'   => 'Civic',
            'year'    => 1999,
            'price'   => 120000,
            'color'   => 'Preto',
            'mileage' => 15000,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['year']);
    }

    public function test_cannot_create_vehicle_with_negative_price(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/vehicles', [
            'type'    => 'car',
            'model'   => 'Civic',
            'year'    => 2022,
            'price'   => -100,
            'color'   => 'Preto',
            'mileage' => 15000,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['price']);
    }

    public function test_cannot_create_vehicle_without_color(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/vehicles', [
            'type'    => 'car',
            'model'   => 'Civic',
            'year'    => 2022,
            'price'   => 120000,
            'mileage' => 15000,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['color']);
    }

    public function test_cannot_create_vehicle_with_negative_mileage(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/vehicles', [
            'type'    => 'car',
            'model'   => 'Civic',
            'year'    => 2022,
            'price'   => 120000,
            'color'   => 'Preto',
            'mileage' => -1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['mileage']);
    }

    public function test_can_update_vehicle(): void
    {
        $token = $this->authenticate();
        $vehicle = Vehicle::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer $token")->putJson("/api/vehicles/{$vehicle->id}", [
            'model' => 'Update Civic',
        ]);

        $response->assertStatus(200)->assertJsonPath('data.model', 'Update Civic');
    }

    public function test_can_delete_vehicle(): void
    {
        $token = $this->authenticate();
        $vehicle = Vehicle::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer $token")->deleteJson("/api/vehicles/{$vehicle->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('vehicles', [
            'id' => $vehicle->id
        ]);
    }
}
