<?php

use App\Events\Reservation\ReservationCreated;
use App\Data\ReservationType;
use App\Mail\Reservation\ReservationCreatedMail;
use App\Mail\Reservation\VerifyGuestReservationMail;
use App\Models\Group;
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
    // Fixed future time that satisfies StartTimeAfterNow, opening hours,
    // min/max duration and future limit all at once
    $this->start = Carbon::tomorrow()->setTime(10, 0);
    $this->end = $this->start->copy()->addMinutes(90);
    $this->user = User::factory()->create();

    $this->admin = $this->userWithPermissions('manage_reservation_global');

    setDayLimit(30);
});

describe('ReservationService - Store', function () {
    // Auth
    it('prevents unauthenticated user from creating reservation for themselves', function () {
        $result = $this->service->store(validReservationData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows authenticated user to create reservation for themselves', function () {
        actingAs($this->user);

        $result = $this->service->store(validReservationData());

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents user from creating reservation on behalf of another user', function () {
        $otherUser = User::factory()->create();
        actingAs($otherUser);

        $result = $this->service->store(validReservationData([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]));

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('prevents user from creating reservation on behalf of a group they do not belong to', function () {
        $otherGroup = Group::factory()->create();
        actingAs($this->user);

        $result = $this->service->store(validReservationData([
            'reserver_id' => $otherGroup->id,
            'reserver_type' => Group::class,
        ]));

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows admin to create reservation on behalf of another user', function () {
        actingAs($this->admin);

        $result = $this->service->store(validReservationData([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    it('allows user to create reservation on behalf of their group', function () {
        $group = $this->admin->groups->first();
        actingAs($this->admin);

        $result = $this->service->store(validReservationData([
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    // Validation
    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->user);
        $data = validReservationData();
        unset($data[$field]);

        try {
            $this->service->store($data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
        }
    })->with('reservation required fields');

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->user);
        $data = validReservationData($overrides());

        try {
            $result = $this->service->store($data);
            expect($result->isError())->toBeTrue()
                ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
        }
    })->with('reservation invalid values');

    // Validators
    it('fails when reservation overlaps existing reservation', function () {
        actingAs($this->user);

        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        try {
            $this->service->store(validReservationData());
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('start_time');
        }
    });

    it('fails when reservation is outside opening hours', function () {
        actingAs($this->user);

        $data = validReservationData([
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]);

        try {
            $this->service->store($data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('start_time');
        }
    });

    it('fails when reservation duration is shorter than minimum', function () {
        actingAs($this->user);

        $data = validReservationData([
            'end_time' => $this->start->copy()->addMinutes(30)->format('H:i'), // < min 60
        ]);

        try {
            $this->service->store($data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('end_time');
        }
    });

    it('fails when reservation is too far in the future', function () {
        actingAs($this->user);

        setDayLimit(5);

        $start = Carbon::tomorrow()->addDays(10)->setTime(10, 0);
        $end = $start->copy()->addMinutes(90);

        $data = validReservationData([
            'date' => $start->toDateString(),
            'start_time' => $start->format('H:i'),
            'end_time' => $end->format('H:i'),
        ]);

        try {
            $this->service->store($data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('date');
        }
    });

    // Persistence
    it('persists reservation to the database with correct times', function () {
        actingAs($this->user);

        $this->service->store(validReservationData());

        assertDatabaseHas('reservations', [
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal->value,
            'start_time' => $this->start->toDateTimeString(),
            'end_time' => $this->end->toDateTimeString(),
        ]);
    });


    // Events
    it('fires ReservationCreated event with correct reservation', function () {
        Event::fake();
        actingAs($this->user);

        $result = $this->service->store(validReservationData());
        $reservation = $result->data;

        Event::assertDispatched(ReservationCreated::class, fn (ReservationCreated $event) => 
            $event->reservation->id === $reservation->id
        );
    });

    it('queues ReservationCreatedMail with correct reservation', function () {
        Mail::fake();
        actingAs($this->user);

        $result = $this->service->store(validReservationData());
        $reservation = $result->data;

        Mail::assertSent(ReservationCreatedMail::class, fn (ReservationCreatedMail $mail) => 
            $mail->reservation->id === $reservation->id
        );
        Mail::assertNotSent(VerifyGuestReservationMail::class);
    });

    it('does not fire ReservationCreated when store fails', function () {
        Event::fake();
        actingAs($this->user);

        // Create a conflicting reservation first
        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        expect(fn() => $this->service->store(validReservationData()))
            ->toThrow(ValidationException::class);

        Event::assertNotDispatched(ReservationCreated::class);
    });
});
