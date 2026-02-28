<?php

use App\Models\Reservation;
use App\Services\CapacityReservationService;

it('creates a capacity reservation', function () {
    $reservation = Reservation::factory()->create();

    $service = new CapacityReservationService();

    $data = [
        'title' => 'Test',
        'max_people' => 10,
        'cost' => 99.99,
    ];

    $service->create($reservation, $data);

    $this->assertDatabaseHas('capacity_reservations', [
        'reservation_id' => $reservation->id,
        'reservation_template_id' => null,
        'title' => 'Test',
        'max_people' => 10,
        'cost' => 99.99,
    ]);
});

it('updates a capacity reservation', function () {
    $reservation = Reservation::factory()
        ->hasCapacity([
            'title' => 'Old',
            'max_people' => 5,
            'cost' => 10,
        ])
        ->create();

    $service = new CapacityReservationService();

    $updateData = [
        'title' => 'Updated',
        'max_people' => 20,
        'cost' => 200,
    ];

    $service->update($reservation, $updateData);

    $this->assertDatabaseHas('capacity_reservations', [
        'reservation_id' => $reservation->id,
        'title' => 'Updated',
        'max_people' => 20,
        'cost' => 200,
    ]);
});


it('deletes reservation capacity', function () {

    $reservation = Reservation::factory()
        ->hasCapacity()
        ->create();

    $service = new CapacityReservationService();

    $service->delete($reservation);

    $this->assertDatabaseMissing('capacity_reservations', [
        'reservation_id' => $reservation->id,
    ]);
});
