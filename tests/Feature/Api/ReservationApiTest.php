<?php

use App\Models\Group;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

describe('ReservationController - index', function () {
    it('allows anyone to list reservations', function () {
        $sportField = SportField::factory()->create();
        Reservation::factory()->count(3)->create(['sport_field_id' => $sportField->id]);

        $response = $this->getJson('/api/v1/reservations');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    });

    it('allows user without global manage permission to see only their own or group reservations', function () {
        $sportField = SportField::factory()->create();
        $user = User::factory()->create();

        // Own reservation
        Reservation::factory()->create([
            'sport_field_id' => $sportField->id,
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
        ]);

        // Other reservation
        Reservation::factory()->create([
            'sport_field_id' => $sportField->id,
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/reservations');

        // Should only see their own
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    });

    it('allows user with group manage permission to see group reservations', function () {
        $sportField = SportField::factory()->create();
        $group = Group::factory()->create();
        $user = $this->userWithPermissions('manage_reservation_group', $group);

        // Group reservation
        Reservation::factory()->create([
            'sport_field_id' => $sportField->id,
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
        ]);

        // Other reservation
        Reservation::factory()->create([
            'sport_field_id' => $sportField->id,
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/reservations');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    });
});

describe('ReservationController - myReservations', function () {
    it('allows user to list their own reservations via my-reservations endpoint', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();

        // Own reservation
        Reservation::factory()->create([
            'sport_field_id' => $sportField->id,
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
        ]);

        // Other reservation
        Reservation::factory()->create([
            'sport_field_id' => $sportField->id,
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/my-reservations');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    });
});

describe('ReservationController - show', function () {
    it('prevents unauthorized user from seeing a specific reservation they do not own', function () {
        $reservation = Reservation::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/reservations/{$reservation->id}");

        $response->assertStatus(403);
    });

    it('allows authorized user to see a specific reservation', function () {
        $user = User::factory()->create();
        $reservation = Reservation::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/reservations/{$reservation->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $reservation->id);
    });
});

describe('ReservationController - store', function () {
    it('allows user to create a reservation for themselves', function () {
        setUserReservationDays(14);
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();

        $data = [
            'sport_field_id' => $sportField->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'type' => 'Normal',
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
        ];

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/reservations', $data);

        $response->assertStatus(201)
            ->assertJsonPath('message', __('toast.reservation_created_successfully'));

        $this->assertDatabaseHas('reservations', [
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
        ]);
    });

    it('allows user to create a reservation for their group if they have permission', function () {
        setUserReservationDays(14);
        $group = Group::factory()->create();
        $user = $this->userWithPermissions('manage_reservation_group', $group);
        $sportField = SportField::factory()->create();

        $data = [
            'sport_field_id' => $sportField->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '12:00',
            'end_time' => '13:00',
            'type' => 'Normal',
            'reserver_type' => Group::class,
            'reserver_id' => $group->id,
        ];

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/reservations', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('reservations', [
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
        ]);
    });

    it('allows guest to create a reservation', function () {
        setUserReservationDays(14);
        toggleGuestVerification(false);
        $sportField = SportField::factory()->create();

        $data = [
            'sport_field_id' => $sportField->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '14:00',
            'end_time' => '15:00',
            'type' => 'Normal',
            'reserver_type' => 'App\Models\Guest',
            'reserver_id' => 0, // Guest doesn't have ID yet
            'guest_data' => [
                'name' => 'John Guest',
                'email' => 'guest@example.com',
                'phone' => '+420123456789',
                'gdpr_agreement' => true,
            ],
        ];

        $response = $this->postJson('/api/v1/reservations', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('guests', ['email' => 'guest@example.com']);
        $this->assertDatabaseHas('reservations', [
            'reserver_type' => 'App\Models\Guest',
            'sport_field_id' => $sportField->id,
        ]);
    });

    it('prevents guest from creating reservation without gdpr agreement', function () {
        setUserReservationDays(14);
        $sportField = SportField::factory()->create();

        $data = [
            'sport_field_id' => $sportField->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '14:00',
            'end_time' => '15:00',
            'type' => 'Normal',
            'reserver_type' => 'App\Models\Guest',
            'reserver_id' => 0,
            'guest_data' => [
                'name' => 'John Guest',
                'email' => 'guest@example.com',
                'phone' => '+420123456789',
                'gdpr_agreement' => false,
            ],
        ];

        $response = $this->postJson('/api/v1/reservations', $data);

        // Assuming it fails with validation or service error
        $response->assertStatus(422);
    });
});

describe('ReservationController - update', function () {
    it('allows authorized user to update their reservation', function () {
        setUserReservationDays(14);
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();
        $reservation = Reservation::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
            'start_time' => now()->addDay()->setTime(10, 0),
            'end_time' => now()->addDay()->setTime(11, 0),
        ]);

        $data = [
            'sport_field_id' => $sportField->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '11:00',
            'end_time' => '12:00',
            'type' => 'Normal',
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
        ];

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/reservations/{$reservation->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'start_time' => now()->addDay()->setTime(11, 0)->format('Y-m-d H:i:00'),
        ]);
    });

    it('prevents user from updating someone else reservation', function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $reservation = Reservation::factory()->create([
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class,
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/reservations/{$reservation->id}", [
            'sport_field_id' => $reservation->sport_field_id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'type' => 'Normal',
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
        ]);

        $response->assertStatus(403);
    });

    it('allows authorized user to partially update their capacity reservation', function () {
        setUserReservationDays(14);
        $user = $this->userWithGlobalPermissions('manage_capacity_reservation_global');
        $sportField1 = SportField::factory()->create();
        $sportField2 = SportField::factory()->create();

        $reservation = Reservation::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField1->id,
            'type' => \App\Data\ReservationType::Capacity,
            'start_time' => now()->addDay()->setTime(10, 0),
            'end_time' => now()->addDay()->setTime(11, 0),
        ]);

        \App\Models\CapacityReservation::create([
            'reservation_id' => $reservation->id,
            'max_people' => 10,
            'title' => 'Initial Title',
            'cost' => 50,
        ]);

        // Partial update: only sport_field_id
        $data = [
            'sport_field_id' => $sportField2->id,
        ];

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/reservations/{$reservation->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'sport_field_id' => $sportField2->id,
        ]);

        $this->assertDatabaseHas('capacity_reservations', [
            'reservation_id' => $reservation->id,
            'max_people' => 10,
        ]);
    });

    it('allows authorized user to partially update type_data', function () {
        setUserReservationDays(14);
        $user = $this->userWithGlobalPermissions('manage_capacity_reservation_global');
        $sportField = SportField::factory()->create();

        $reservation = Reservation::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
            'type' => \App\Data\ReservationType::Capacity,
            'start_time' => now()->addDay()->setTime(10, 0),
            'end_time' => now()->addDay()->setTime(11, 0),
        ]);

        \App\Models\CapacityReservation::create([
            'reservation_id' => $reservation->id,
            'max_people' => 10,
            'title' => 'Initial Title',
            'cost' => 50,
        ]);

        // Partial update: only max_people in type_data
        $data = [
            'type_data' => [
                'max_people' => 20,
            ],
        ];

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/reservations/{$reservation->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('capacity_reservations', [
            'reservation_id' => $reservation->id,
            'max_people' => 20,
            'title' => 'Initial Title', // Should remain unchanged
        ]);
    });
});

describe('ReservationController - destroy', function () {
    it('allows authorized user to delete their reservation', function () {
        setUserReservationDays(14);
        $user = User::factory()->create();
        $reservation = Reservation::factory()->upcoming()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
        ]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/reservations/{$reservation->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);
    });
});

describe('ReservationController - searchReservers', function () {
    it('allows search reservers to return results', function () {
        $user = User::factory()->create(['name' => 'John Doe']);
        $admin = $this->userWithGlobalPermissions('manage_reservation_global');

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/search-reservers?search=John');

        $response->assertStatus(200);

        $results = collect($response->json());
        expect($results->pluck('name'))->toContain('John Doe');
    });
});
