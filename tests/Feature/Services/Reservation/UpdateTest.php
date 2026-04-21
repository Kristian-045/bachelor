<?php

use App\Events\Reservation\ReservationUpdated;
use App\Data\ReservationType;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = SportField::factory()->create([
        'min_booking_duration' => 60,
        'max_booking_duration' => 120,
        'opening_hours' => array_fill(0, 7, [
            'open' => '08:00',
            'close' => '22:00',
            'closed' => false,
        ]),
    ]);
    $this->start = Carbon::tomorrow()->setTime(10, 0);
    $this->end = $this->start->copy()->addMinutes(90);
    $this->user = User::factory()->create();
    $this->admin = $this->userWithPermissions('manage_reservation_global');
    $this->reservation = Reservation::factory()->create([
        'sport_field_id' => $this->sportField->id,
        'reserver_id' => $this->user->id,
        'reserver_type' => User::class,
        'type' => ReservationType::Normal,
        'start_time' => $this->start,
        'end_time' => $this->end,
    ]);

    setDayLimit(30);
});

function validUpdateReservationData(array $overrides = []): array
{
    $newStart = test()->start->copy()->addDays(2)->setTime(10, 0);
    $newEnd = $newStart->copy()->addMinutes(90);

    return validReservationData(array_merge([
        'date' => $newStart->toDateString(),
        'start_time' => $newStart->format('H:i'),
        'end_time' => $newEnd->format('H:i'),
    ], $overrides));
}

describe('ReservationService - Update', function () {
    // Auth
    it('prevents unauthenticated user from updating reservation', function () {
        $result = $this->service->update($this->reservation, validUpdateReservationData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows owner to update their own reservation', function () {
        actingAs($this->user);

        $result = $this->service->update($this->reservation, validUpdateReservationData());

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents user from updating another users reservation', function () {
        $otherUser = User::factory()->create();
        actingAs($otherUser);

        $result = $this->service->update($this->reservation, validUpdateReservationData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows admin to update any reservation', function () {
        actingAs($this->admin);

        $result = $this->service->update($this->reservation, validUpdateReservationData());

        expect($result->isSuccess())->toBeTrue();
    });

    it('allows guest to update their reservation with valid token', function () {
        $plainToken = Str::random(64);
        $guestReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'type' => ReservationType::Normal,
            'reserver_type' => Guest::class,
            'reserver_id' => Guest::factory()->create()->id,
            'token' => Hash::make($plainToken),
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $result = $this->service->update($guestReservation, validUpdateReservationData([
            'reserver_id' => $guestReservation->reserver_id,
            'reserver_type' => Guest::class,
        ]), $plainToken);

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents guest from updating with invalid token', function () {
        $guestReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'type' => ReservationType::Normal,
            'reserver_type' => Guest::class,
            'reserver_id' => Guest::factory()->create()->id,
            'token' => Hash::make(Str::random(64)),
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $result = $this->service->update($guestReservation, validUpdateReservationData([
            'reserver_type' => Guest::class,
            'reserver_id' => $guestReservation->reserver_id,
        ]), 'wrong-token');

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('prevents updating a past reservation without manage_old permission', function () {
        actingAs($this->user);

        $pastReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => Carbon::now()->subDays(2)->setTime(10, 0),
            'end_time' => Carbon::now()->subDays(2)->setTime(11, 30),
        ]);

        $result = $this->service->update($pastReservation, validUpdateReservationData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows updating a past reservation with manage_old permission', function () {
        $adminWithOld = $this->userWithPermissions(['manage_reservation_global', 'manage_old_reservation_global']);
        actingAs($adminWithOld);

        $pastReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => Carbon::now()->subDays(2)->setTime(10, 0),
            'end_time' => Carbon::now()->subDays(2)->setTime(11, 30),
        ]);

        $result = $this->service->update($pastReservation, validUpdateReservationData());

        expect($result->isSuccess())->toBeTrue();
    });

    // Validation
    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->user);
        $data = validUpdateReservationData();
        unset($data[$field]);

        try {
            $this->service->update($this->reservation, $data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
        }
    })->with('reservation required fields');

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->user);
        $data = validUpdateReservationData($overrides());

        try {
            $result = $this->service->update($this->reservation, $data);
            expect($result->isError())->toBeTrue()
                ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
        }
    })->with('reservation invalid values');

    it('allows update with same time slot as the reservation being updated', function () {
        actingAs($this->user);

        $result = $this->service->update($this->reservation, validUpdateReservationData([
            'date' => $this->start->toDateString(),
            'start_time' => $this->start->format('H:i'),
            'end_time' => $this->end->format('H:i'),
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    // after validators
    it('prevents overlapping reservations', function () {
        actingAs($this->user);

        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        try {
            $this->service->update(
                $this->reservation,
                validUpdateReservationData([
                    'date' => $this->start->toDateString(),
                    'start_time' => $this->start->format('H:i'),
                    'end_time' => $this->end->format('H:i'),
                ])
            );
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('start_time');
        }
    });

    it('prevents reservation outside opening hours', function () {
        actingAs($this->user);

        try {
            $this->service->update(
                $this->reservation,
                validUpdateReservationData([
                    'start_time' => '07:00',
                    'end_time' => '08:00',
                ])
            );
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('start_time');
        }
    });

    it('prevents reservation shorter than minimum duration', function () {
        actingAs($this->user);

        try {
            $this->service->update(
                $this->reservation,
                validUpdateReservationData([
                    'start_time' => '10:00',
                    'end_time' => '10:30',
                ])
            );
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('end_time');
        }
    });

    it('prevents reservation beyond future limit', function () {
        actingAs($this->user);

        $future = Carbon::tomorrow()->addDays(31);

        try {
            $this->service->update(
                $this->reservation,
                validUpdateReservationData([
                    'date' => $future->toDateString(),
                ])
            );
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('date');
        }
    });

    // Persistence
    it('updates the reservation in the database with correct times', function () {
        actingAs($this->user);
        $newStart = $this->start->copy()->addDays(2)->setTime(14, 0);
        $newEnd = $newStart->copy()->addMinutes(90);

        $this->service->update($this->reservation, validUpdateReservationData([
            'date' => $newStart->toDateString(),
            'start_time' => $newStart->format('H:i'),
            'end_time' => $newEnd->format('H:i'),
        ]));

        assertDatabaseHas('reservations', [
            'id' => $this->reservation->id,
            'start_time' => $newStart->toDateTimeString(),
            'end_time' => $newEnd->toDateTimeString(),
        ]);
    });

    it('allows admin to change the reserver', function () {
        actingAs($this->admin);

        $otherUser = User::factory()->create();

        $result = $this->service->update($this->reservation, validUpdateReservationData([
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class,
        ]));

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseHas('reservations', [
            'id' => $this->reservation->id,
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class,
        ]);
    });

    it('prevents owner from changing the reserver to someone else', function () {
        actingAs($this->user);

        $otherUser = User::factory()->create();

        $result = $this->service->update($this->reservation, validUpdateReservationData([
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class,
        ]));

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    // Events
    it('fires ReservationUpdated event with correct reservation', function () {
        Event::fake();
        actingAs($this->user);

        $this->service->update($this->reservation, validUpdateReservationData());

        Event::assertDispatched(ReservationUpdated::class, fn ($event) => 
            $event->reservation->id === $this->reservation->id
        );
    });

    it('does not fire ReservationUpdated when update fails', function () {
        Event::fake();
        actingAs($this->user);

        $conflicting = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start->copy()->addDays(2)->setTime(10, 0),
            'end_time' => $this->start->copy()->addDays(2)->setTime(11, 30),
        ]);

        try {
            $this->service->update($this->reservation, validUpdateReservationData());
        } catch (ValidationException $e) {}

        Event::assertNotDispatched(ReservationUpdated::class);
    });
});
