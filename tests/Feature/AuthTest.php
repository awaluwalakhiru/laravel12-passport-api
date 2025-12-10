<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // public function test_register_creates_user_and_returns_201()
    // {
    //     $payload = [
    //         'name' => 'Test User',
    //         'email' => 'testuser@example.com',
    //         'password' => 'password',
    //     ];

    //     $response = $this->postJson('/api/register', $payload);

    //     $response->assertStatus(HttpResponse::HTTP_CREATED)
    //         ->assertJson(['message' => 'User registered successfully']);

    //     $this->assertDatabaseHas('users', ['email' => 'testuser@example.com', 'password' => 'password']);
    // }

    // public function test_login_returns_token_on_valid_credentials()
    // {
    //     $user = User::factory()->create();

    //     $response = $this->postJson('/api/login', [
    //         'email' => $user->email,
    //         'password' => 'password',
    //     ]);

    //     $response->assertStatus(HttpResponse::HTTP_OK)
    //         ->assertJsonStructure(['token']);
    // }

    // public function test_login_fails_with_invalid_credentials()
    // {
    //     $user = User::factory()->create();

    //     $response = $this->postJson('/api/login', [
    //         'email' => $user->email,
    //         'password' => 'wrong-password',
    //     ]);

    //     $response->assertStatus(HttpResponse::HTTP_UNAUTHORIZED)
    //         ->assertJson(['message' => 'Invalid credentials']);
    // }

    // public function test_user_endpoint_requires_authentication()
    // {
    //     $this->getJson('/api/user')
    //         ->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    // }

    // public function test_user_endpoint_returns_authenticated_user()
    // {
    //     $user = User::factory()->create();
    //     Passport::actingAs($user);

    //     $this->getJson('/api/user')
    //         ->assertStatus(HttpResponse::HTTP_OK)
    //         ->assertJsonFragment(['email' => $user->email]);
    // }
}
