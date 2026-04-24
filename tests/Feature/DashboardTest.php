<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate(): string
    {
        $user = User::factory()->create();
        return $user->createToken('api-token')->plainTextToken;
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeader('Authorization', "Bearer $token")->getJson('/api/dashboard');
             
        $response->assertStatus(200)->assertJsonStructure([
            'total_vehicles',
            'total_leads',
            'most_requested_vehicle',
        ]);
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->getJson('/api/dashboard');
        $response->assertStatus(401);
    }

    public function test_dashboard_returns_correct_counts(): void
    {
        $token =  $this->authenticate();
        $vehicles = Vehicle::factory()->count(3)->create();
        Lead::factory()->count(5)->create(['vehicle_id' => $vehicles->first()->id]);

        $response = $this->withHeader('Authorization', "Bearer $token")->getJson('/api/dashboard');

        $response->assertStatus(200)->assertJsonPath('total_vehicles', 3)
            ->assertJsonPath('total_leads', 5);
    }

    public function test_dashboard_returns_most_requested_vehicle(): void
    {
        $token = $this->authenticate();
        $vehicle = Vehicle::factory()->create();
        Lead::factory()->count(3)->create(['vehicle_id' => $vehicle->id]);

        $response = $this->withHeader('Authorization', "Bearer $token")->getJson('/api/dashboard');

        $response->assertStatus(200)->assertJsonPath(
            'most_requested_vehicle',
            $vehicle->brand . ' ' . $vehicle->model
        );
    }
}
