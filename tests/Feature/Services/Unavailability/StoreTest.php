<?php

use App\Data\ReservationType;
use App\Events\Reservation\ReservationCreated;
use App\Models\Group;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationService;
use Carbon\Carbon;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = makeStandardSportField();
    $this->start = Carbon::tomorrow()->setTime(10, 0);
    $this->end = $this->start->copy()->addMinutes(90);
    $this->user = $this->userWithPermissions(['manage_reservation_group', 'manage_unavailability_global']);
    $this->group = $this->user->groups()->sole();

    setDayLimit(30);
});

describe('UnavailabilityReservation - store', function () {
    // Auth & Permission
    it('denies user without unavailability permission', function () {
        $userWithoutPermission = User::factory()->create();
        actingAs($userWithoutPermission);

        $result = $this->service->store(validUnavailabilityData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('creates reservation and unavailability extension correctly', function () {
        actingAs($this->user);

        $result = $this->service->store(validUnavailabilityData([
            'type_data' => ['reason' => 'Field repair'],
        ]));

        $reservation = $result->data;

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'type' => ReservationType::Unavailability->value,
            'sport_field_id' => $this->sportField->id,
        ]);

        assertDatabaseHas('unavailabilities', [
            'reservation_id' => $reservation->id,
            'reason' => 'Field repair',
        ]);
    });

});
