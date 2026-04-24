<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LeadTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate(): string
    {
        $user =  User::factory()->create();
        return $user->createToken('api-token')->plainTextToken;
    }

    public function test_anyone_can_create_lead(): void
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->postJson('/api/leads', [
            'name'       => 'João Silva',
            'email'      => 'joao@email.com',
            'phone'      => '11999991111',
            'vehicle_id' => $vehicle->id,
            'message'    => 'Tenho interesse!',
        ]);

        $response->assertStatus(201)->assertJsonStructure([
            'message',
            'data'
        ]);
    }

    public function test_cannot_create_lead_with_invalid_email(): void
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->postJson('/api/leads', [
            'name'       => 'João Silva',
            'email'      => 'email-invalido',
            'phone'      => '11999991111',
            'vehicle_id' => $vehicle->id,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_cannot_create_lead_without_phone(): void
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->postJson('/api/leads', [
            'name'       => 'João Silva',
            'email'      => 'joao@email.com',
            'vehicle_id' => $vehicle->id,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['phone']);
    }

    public function test_cannot_create_lead_with_invalid_phone(): void
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->postJson('/api/leads', [
            'name'       => 'João Silva',
            'email'      => 'joao@email.com',
            'phone'      => '999',
            'vehicle_id' => $vehicle->id,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['phone']);
    }

    public function  test_cannot_create_lead_with_nonexistent_vehicle(): void
    {
        $response = $this->postJson('/api/leads', [
            'name'       => 'João Silva',
            'email'      => 'joao@email.com',
            'phone'      => '11999991111',
            'vehicle_id' => 999,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['vehicle_id']);
    }

    public function test_authenticated_user_can_list_leads(): void
    {
        $token = $this->authenticate();
        Lead::factory()->count(3)->create();

        $response = $this->withHeader('Authorization', "Bearer $token")->getJson('/api/leads');

        $response->assertStatus(200)->assertJsonStructure([
            'message', 
            'data'
        ]);
    }

    public function test_unauthenticated_user_cannot_list_leads(): void
    {
        $response = $this->getJson('/api/leads');
        $response->assertStatus(401);
    }

    public function test_can_list_leads_by_vehicle(): void
    {
        $token = $this->authenticate();
        $vehicle = Vehicle::factory()->create();
        Lead::factory()->count(3)->create(['vehicle_id' => $vehicle->id]);

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson("/api/vehicles/{$vehicle->id}/leads");

        $response->assertStatus(200)->assertJsonStructure([
            'message', 
            'data'
        ]);
    }

    public function test_unauthenticated_user_cannot_list_leads_by_vehicle(): void
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->getJson("/api/vehicles/{$vehicle->id}/leads");

        $response->assertStatus(401);
    }
}
