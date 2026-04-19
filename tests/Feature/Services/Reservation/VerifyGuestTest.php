<?php

use App\Events\Reservation\ReservationCreated;
use App\Models\Guest;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Support\Facades\Event;

describe('ReservationService - VerifyGuest', function () {
    beforeEach(function () {
        $this->service = app(ReservationService::class);
    });

    it('successfully verifies an unverified guest reservation', function () {
        Event::fake();

        $guest = Guest::factory()->create();
        $reservation = Reservation::factory()->unverified()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
        ]);

        $result = $this->service->verifyGuest($reservation);

        expect($result->isSuccess())->toBeTrue()
            ->and($result->message)->toBe(__('toast.reservation_successfully_verified'))
            ->and($result->data)->toBeString();

        $reservation->refresh();
        expect($reservation->verified_at)->not->toBeNull()
            ->and($reservation->token)->not->toBeNull();

        Event::assertDispatched(ReservationCreated::class, function ($event) use ($reservation, $result) {
            return $event->reservation->id === $reservation->id && $event->plain_token === $result->data;
        });
    });

    it('returns a warning if reservation is already verified', function () {
        $guest = Guest::factory()->create();
        $reservation = Reservation::factory()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
            'verified_at' => now(),
        ]);

        $result = $this->service->verifyGuest($reservation);

        expect($result->isWarning())->toBeTrue()
            ->and($result->message)->toBe(__('toast.reservation_already_verified'));
    });
});
