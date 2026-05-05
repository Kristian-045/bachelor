<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('AuthController - register', function () {
    it('allows user to register', function () {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+420123456789',
            'password' => 'password',
            'password_confirmation' => 'password',
            'gdpr_agreement' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['token', 'data'])
            ->assertJsonPath('data.name', 'John Doe')
            ->assertJsonPath('data.email', 'john@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'phone' => '+420123456789',
        ]);
    });
});

describe('AuthController - login', function () {
    it('allows user to login', function () {
        $user = User::factory()->create([
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'data'])
            ->assertJsonPath('data.name', $user->name)
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.phone', $user->phone);
    });

    it('prevents login with invalid credentials', function () {
        $user = User::factory()->create([
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });
});

describe('AuthController - me', function () {
    it('allows user to get their details', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/user');

        $response->assertStatus(200)
            ->assertJsonPath('data.email', $user->email);
    });
});

describe('AuthController - logout', function () {
    it('allows user to logout', function () {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/auth/logout');

        $response->assertStatus(200);
        expect($user->tokens()->count())->toBe(0);
    });
});
