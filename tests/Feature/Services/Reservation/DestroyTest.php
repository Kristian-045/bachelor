<?php

use App\Events\Reservation\ReservationDeleted;
use App\Data\ReservationType;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\CapacityReservationService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = makeStandardSportField();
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
});

describe('ReservationService - destroy', function () {
// Auth
    it('prevents unauthenticated user from deleting reservation', function () {
        $result = $this->service->destroy($this->reservation);

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows owner to delete their own reservation', function () {
        actingAs($this->user);
        $reservation_id = $this->reservation->id;

        $result = $this->service->destroy($this->reservation);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('reservations', ['id' => $reservation_id]);
    });

    it('prevents user from deleting another users reservation', function () {
        $otherUser = User::factory()->create();
        actingAs($otherUser);

        $result = $this->service->destroy($this->reservation);

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows admin to delete any reservation', function () {
        actingAs($this->admin);
        $reservation_id = $this->reservation->id;

        $result = $this->service->destroy($this->reservation);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('reservations', ['id' => $reservation_id]);
    });

    it('allows guest to delete their reservation with valid token', function () {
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

        $result = $this->service->destroy($guestReservation, $plainToken);

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents guest from deleting with invalid token', function () {
        $guestReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'type' => ReservationType::Normal,
            'reserver_type' => Guest::class,
            'reserver_id' => Guest::factory()->create()->id,
            'token' => Hash::make(Str::random(64)),
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $result = $this->service->destroy($guestReservation, 'wrong-token');

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('prevents deleting a past reservation without manage_old permission', function () {
        actingAs($this->user);

        $pastReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => Carbon::yesterday()->setTime(10, 0),
            'end_time' => Carbon::yesterday()->setTime(11, 30),
        ]);

        $result = $this->service->destroy($pastReservation);

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows deleting a past reservation with manage_old permission', function () {
        $adminWithOld = $this->userWithPermissions([
            'manage_reservation_global',
            'manage_old_reservation_global',
        ]);
        actingAs($adminWithOld);

        $pastReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => Carbon::now()->subDays(2)->setTime(10, 0),
            'end_time' => Carbon::now()->subDays(2)->setTime(11, 30),
        ]);

        $result = $this->service->destroy($pastReservation);

        expect($result->isSuccess())->toBeTrue();
    });

// Events
    it('fires ReservationDeleted event for normal reservation', function () {
        Event::fake();
        actingAs($this->user);

        $this->service->destroy($this->reservation);

        Event::assertDispatched(ReservationDeleted::class);
    });

    it('does not fire ReservationDeleted event for unavailability reservation', function () {
        Event::fake();
        actingAs($this->admin);

        $unavailability = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'type' => ReservationType::Unavailability,
            'reserver_id' => $this->admin->id,
            'reserver_type' => User::class,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $this->service->destroy($unavailability);

        Event::assertNotDispatched(ReservationDeleted::class);
    });

    it('does not delete reservation if service destroy fails', function () {
        actingAs($this->admin);

        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'type' => ReservationType::Capacity,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        // Fake service failure
        $mock = Mockery::mock(CapacityReservationService::class);
        $mock->shouldReceive('destroy')
            ->andThrow(new Exception('Service failed'));

        app()->instance(CapacityReservationService::class, $mock);

        $result = $this->service->destroy($reservation);

        expect($result->isError())->toBeTrue();

        assertDatabaseHas('reservations', [
            'id' => $reservation->id,
        ]);
    });
});
