<?php

use App\Models\Guest;
use App\Models\Reservation;
use App\Services\GuestService;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertSoftDeleted;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GuestService::class);
    $this->admin = $this->userWithPermissions('manage_guest_global');
});

describe('GuestService - destroy', function () {
    it('prevents guest from deleting', function () {
        $guest = Guest::factory()->create();
        $this->assertGuestDenied(fn() => $this->service->destroy($guest));
    });

    it('prevents user without permission from deleting guest', function () {
        $guest = Guest::factory()->create();
        $this->assertUserDenied(fn() => $this->service->destroy($guest));
    });

    it('deletes guest with permission', function () {
        actingAs($this->admin);
        $guest = Guest::factory()->create();

        $result = $this->service->destroy($guest);

        expect($result->isSuccess())->toBeTrue();
        assertSoftDeleted('guests', ['id' => $guest->id]);
    });

    it('cancels future reservations when guest is deleted', function () {
        actingAs($this->admin);
        $guest = Guest::factory()->create();
        
        $futureReservation = Reservation::factory()->upcoming()->create([
            'reserver_id' => $guest->id,
            'reserver_type' => Guest::class,
        ]);

        $pastReservation = Reservation::factory()->past()->create([
            'reserver_id' => $guest->id,
            'reserver_type' => Guest::class,
        ]);

        $this->service->destroy($guest);

        assertSoftDeleted('guests', ['id' => $guest->id]);
        assertDatabaseMissing('reservations', ['id' => $futureReservation->id]);
        assertDatabaseHas('reservations', ['id' => $pastReservation->id]);
    });

    it('restores guest with permission', function () {
        actingAs($this->admin);
        $guest = Guest::factory()->create();
        $guest->delete();

        $result = $this->service->restore($guest);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseHas('guests', [
            'id' => $guest->id,
            'deleted_at' => null
        ]);
    });

    it('prevents user without permission from restoring guest', function () {
        $guest = Guest::factory()->create();
        $guest->delete();

        $this->assertUserDenied(fn() => $this->service->restore($guest));
    });

    it('allows manager to view guest details', function () {
        actingAs($this->admin);
        $guest = Guest::factory()->create();

        expect(Gate::allows('viewDetails', $guest))->toBeTrue();
    });
});
