<?php

use App\Models\SportField;

describe('SportFieldController - index', function () {
    it('allows anyone to list sport fields', function () {
        SportField::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/sport-fields');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    });
});

describe('SportFieldController - store', function () {
    it('prevents guest from creating sport field', function () {
        $response = $this->postJson('/api/v1/sport-fields', [
            'name' => 'New Field',
        ]);

        $response->assertStatus(401);
    });

    it('allows admin to create sport field', function () {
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
});

describe('SportFieldController - update', function () {
    it('allows admin to partially update a sport field', function () {
        $admin = $this->userWithGlobalPermissions('manage_sport_field_global');
        $sportField = SportField::factory()->create([
            'name' => 'Original Name',
            'hourly_rate' => 100,
        ]);

        $data = [
            'name' => 'Updated Name',
        ];

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/sport-fields/{$sportField->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('sport_fields', [
            'id' => $sportField->id,
            'name' => 'Updated Name',
            'hourly_rate' => 100, // Should remain unchanged
        ]);
    });
});

describe('SportFieldController - show', function () {
    it('allows anyone to view a sport field', function () {
        $sportField = SportField::factory()->create();

        $response = $this->getJson("/api/v1/sport-fields/{$sportField->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $sportField->id);
    });
});

describe('SportFieldController - destroy', function () {
    it('prevents guest from deleting sport field', function () {
        $sportField = SportField::factory()->create();

        $response = $this->deleteJson("/api/v1/sport-fields/{$sportField->id}");

        $response->assertStatus(401);
    });

    it('allows admin to delete sport field', function () {
        $user = $this->userWithGlobalPermissions('manage_sport_field_global');
        $sportField = SportField::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/sport-fields/{$sportField->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('sport_fields', ['id' => $sportField->id]);
    });
});
