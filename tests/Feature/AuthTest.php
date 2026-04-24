<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('123456'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'     => $user->email,
            'password'  => '123456',
        ]);

        $response->assertStatus(200)->assertJsonStructure(['token']);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'email'     => 'wrong@email.com',
            'password'  => 'wrongpassword',
        ]);

        $response->assertStatus(401)->assertJson([
            'message'   => 'Invalid credentials'
        ]);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")->postJson('/api/logout');

        $response->assertStatus(200)->assertJson([
            'message' => 'Logout successful'
        ]);
    }
}
