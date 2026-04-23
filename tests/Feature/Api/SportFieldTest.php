<?php

use App\Models\SportField;
use App\Models\User;

test('anyone can list sport fields', function () {
    SportField::factory()->count(3)->create();

    $response = $this->getJson('/api/v1/sport-fields');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

test('guest cannot create sport field', function () {
    $response = $this->postJson('/api/v1/sport-fields', [
        'name' => 'New Field',
    ]);

    $response->assertStatus(401);
});

test('admin can create sport field', function () {
    $user = $this->userWithGlobalPermissions('manage_sport_field_global');

    $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/sport-fields', [
        'name' => 'New Field',
        'hourly_rate' => 10,
        'min_booking_duration' => 60,
        'max_booking_duration' => 120,
        'opening_hours' => array_fill(0, 7, ['closed' => false, 'open' => '08:00', 'close' => '22:00']),
    ]);

    $response->assertStatus(201);
    $this->assertDatabaseHas('sport_fields', ['name' => 'New Field']);
});
