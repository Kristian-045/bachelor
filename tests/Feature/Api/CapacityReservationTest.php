<?php

use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\User;
use App\Models\SportField;
use App\Data\ReservationType;

describe('CapacityReservationController - attend', function () {
    it('allows user to attend a capacity reservation', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();

        $reservation = Reservation::factory()->upcoming()->create([
            'sport_field_id' => $sportField->id,
            'type' => ReservationType::Capacity,
        ]);

        $capacity = CapacityReservation::create([
            'reservation_id' => $reservation->id,
            'max_people' => 10,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/v1/capacity-reservations/{$capacity->id}/attend");

        $response->assertStatus(200);
        $this->assertDatabaseHas('reservation_attendees', [
            'capacity_reservation_id' => $capacity->id,
            'user_id' => $user->id,
        ]);
    });

    it('allows user to attend on behalf of another user if they have permission', function () {
        $admin = $this->userWithGlobalPermissions('manage_capacity_reservation_global');
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();

        $reservation = Reservation::factory()->upcoming()->create([
            'sport_field_id' => $sportField->id,
            'type' => ReservationType::Capacity,
        ]);

        $capacity = CapacityReservation::create([
            'reservation_id' => $reservation->id,
            'max_people' => 10,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/capacity-reservations/{$capacity->id}/attend", [
                'user_id' => $user->id,
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('reservation_attendees', [
            'capacity_reservation_id' => $capacity->id,
            'user_id' => $user->id,
        ]);
    });
});

describe('CapacityReservationController - cancelAttendance', function () {
    it('allows user to cancel their attendance', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();

        $reservation = Reservation::factory()->upcoming()->create([
            'sport_field_id' => $sportField->id,
            'type' => ReservationType::Capacity,
        ]);

        $capacity = CapacityReservation::create([
            'reservation_id' => $reservation->id,
            'max_people' => 10,
        ]);

        $capacity->attendees()->attach($user->id);

        // Refresh to get the pivot with ID (thanks to withPivot('id') in model)
        $attendee = $capacity->attendees()->first()->pivot;

        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/v1/capacity-reservations/attendees/{$attendee->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('reservation_attendees', [
            'id' => $attendee->id,
        ]);
    });
});
