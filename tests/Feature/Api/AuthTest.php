<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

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

describe('AuthController - forgotPassword', function () {
    it('sends password reset link to user', function () {
        Notification::fake();
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200);
    });
});

describe('AuthController - sendVerificationEmail', function () {
    it('sends verification email to unverified user', function () {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/auth/email/verification-notification');

        $response->assertStatus(200)
            ->assertJsonPath('message', __('auth.verification_link_sent'));
    });

    it('returns error if user is already verified', function () {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/auth/email/verification-notification');

        $response->assertStatus(400)
            ->assertJsonPath('message', __('auth.email_already_verified'));
    });
});
