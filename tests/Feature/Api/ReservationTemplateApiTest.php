<?php

use App\Models\Group;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

describe('ReservationTemplateController - index', function () {
    it('prevents anyone from listing reservation templates', function () {
        $response = $this->getJson('/api/v1/reservation-templates');

        $response->assertStatus(401);
    });

    it('allows authorized user to list reservation templates', function () {
        $user = $this->userWithGlobalPermissions('manage_reservation_template_global');
        ReservationTemplate::factory()->count(3)->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/reservation-templates');

        $response->assertStatus(200);
        // 3 templates + 1 or more from system group setup in userWithGlobalPermissions
        expect(count($response->json('data')))->toBeGreaterThanOrEqual(3);
    });

    it('allows user without global permission to see only their own or group templates', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();
        
        // Own template
        ReservationTemplate::factory()->create([
            'sport_field_id' => $sportField->id,
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'created_by' => $user->id,
        ]);
        
        // Other template
        ReservationTemplate::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/reservation-templates');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    });
});

describe('ReservationTemplateController - show', function () {
    it('allows authorized user to see a specific reservation template', function () {
        $user = User::factory()->create();
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'created_by' => $user->id,
            'type' => 'Normal',
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/reservation-templates/{$template->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $template->id);
    });
});

describe('ReservationTemplateController - store', function () {
    it('prevents regular user from creating a reservation template', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();

        $data = [
            'sport_field_id' => $sportField->id,
            'title' => 'Weekly Training',
            'from_date' => now()->format('Y-m-d'),
            'until_date' => now()->addMonths(3)->format('Y-m-d'),
            'days_of_week' => [1, 3], // Mon, Wed
            'start_time' => '10:00',
            'end_time' => '11:00',
            'type' => 'Normal',
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
        ];

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/reservation-templates', $data);

        $response->assertStatus(403);
    });

    it('allows admin user to create a reservation template', function () {
        $user = $this->userWithGlobalPermissions('manage_reservation_template_global');
        $sportField = SportField::factory()->create();

        $data = [
            'sport_field_id' => $sportField->id,
            'title' => 'Weekly Training',
            'from_date' => now()->format('Y-m-d'),
            'until_date' => now()->addMonths(3)->format('Y-m-d'),
            'days_of_week' => [1, 3], // Mon, Wed
            'start_time' => '10:00',
            'end_time' => '11:00',
            'type' => 'Normal',
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
        ];

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/reservation-templates', $data);

        $response->assertStatus(201);
    });
});

describe('ReservationTemplateController - update', function () {
    it('allows admin to update a reservation template', function () {
        $user = $this->userWithGlobalPermissions('manage_reservation_template_global');
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'created_by' => $user->id,
            'type' => 'Normal',
        ]);

        $data = [
            'sport_field_id' => $template->sport_field_id,
            'title' => 'Updated Training',
            'days_of_week' => [1, 3, 5],
            'start_time' => '10:00',
            'end_time' => '11:00',
            'type' => 'Normal',
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
        ];

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/reservation-templates/{$template->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('reservation_templates', [
            'id' => $template->id,
            'title' => 'Updated Training',
        ]);
    });

    it('prevents user from updating someone else template', function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class,
            'created_by' => $otherUser->id,
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/reservation-templates/{$template->id}", [
            'sport_field_id' => $template->sport_field_id,
            'title' => 'Hacked Training',
            'days_of_week' => [1],
            'start_time' => '10:00',
            'end_time' => '11:00',
            'type' => 'Normal',
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
        ]);

        $response->assertStatus(403);
    });
});

describe('ReservationTemplateController - destroy', function () {
    it('allows authorized user to delete their reservation template', function () {
        $user = $this->userWithGlobalPermissions('manage_reservation_template_global');
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'created_by' => $user->id,
            'type' => 'Normal',
        ]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/reservation-templates/{$template->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('reservation_templates', ['id' => $template->id]);
    });
});

describe('ReservationTemplateController - destroyWithReservations', function () {
    it('allows authorized user to delete template with reservations', function () {
        $user = $this->userWithGlobalPermissions('manage_reservation_template_global');
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'created_by' => $user->id,
            'type' => 'Normal',
        ]);
        
        $reservations = \App\Models\Reservation::factory()->upcoming()->count(2)->create([
            'template_id' => $template->id,
            'sport_field_id' => $template->sport_field_id,
        ]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/reservation-templates/{$template->id}/with-reservations");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('reservation_templates', ['id' => $template->id]);
        foreach ($reservations as $reservation) {
            $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);
        }
    });
});

describe('ReservationTemplateController - generate', function () {
    it('allows authorized user to generate reservations from template', function () {
        $user = $this->userWithGlobalPermissions('manage_reservation_template_global');
        $sportField = makeStandardSportField();
        $template = ReservationTemplate::factory()
            ->forDays([now()->addDay()->dayOfWeek])
            ->create([
                'sport_field_id' => $sportField->id,
                'reserver_id' => $user->id,
                'reserver_type' => User::class,
                'created_by' => $user->id,
                'start_time' => '10:00:00',
                'end_time' => '11:00:00',
                'from_date' => now()->addDay()->toDateString(),
                'until_date' => now()->addDays(7)->toDateString(),
            ]);

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/reservation-templates/{$template->id}/generate");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'data' => [
                'generated',
                'overlaps',
            ],
        ]);
        expect($response->json('data.generated'))->toBeGreaterThan(0);
    });

    it('prevents user without permission from generating reservations', function () {
        $user = User::factory()->create();
        $template = ReservationTemplate::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/reservation-templates/{$template->id}/generate");

        $response->assertStatus(403);
    });
});
