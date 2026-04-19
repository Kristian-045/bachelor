<?php

use App\Events\Reservation\ReservationCreated;
use App\Models\Guest;
use App\Models\Reservation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;

describe('VerifyGuestReservationController', function () {
    it('verifies reservation and redirects with valid signature', function () {
        Event::fake();

        $guest = Guest::factory()->create();
        $reservation = Reservation::factory()->unverified()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
        ]);

        $verifyUrl = URL::temporarySignedRoute(
            'reservation.verify-guest',
            now()->addMinutes(10),
            ['reservation' => $reservation->id]
        );

        $response = $this->get($verifyUrl);

        $reservation->refresh();

        $response->assertRedirect();
        expect($response->getTargetUrl())->toContain(route('reservation.view', ['reservation' => $reservation]))
            ->and($response->getTargetUrl())->toContain('token=')
            ->and($reservation->verified_at)->not->toBeNull()
            ->and($reservation->token)->not->toBeNull();

        $response->assertSessionHas('toast-success', __('toast.reservation_successfully_verified'));
        Event::assertDispatched(ReservationCreated::class);
    });

    it('redirects if already verified', function () {
        $guest = Guest::factory()->create();
        $reservation = Reservation::factory()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
            'verified_at' => now(),
        ]);

        $verifyUrl = URL::temporarySignedRoute(
            'reservation.verify-guest',
            now()->addMinutes(10),
            ['reservation' => $reservation->id]
        );

        $response = $this->get($verifyUrl);

        $response->assertRedirect(route('reservation.view', ['reservation' => $reservation]));
        $response->assertSessionHas('toast-warning', __('toast.reservation_already_verified'));
    });

    it('fails with 403 status on invalid signature', function () {
        $guest = Guest::factory()->create();
        $reservation = Reservation::factory()->unverified()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
        ]);

        $response = $this->get(route('reservation.verify-guest', ['reservation' => $reservation->id]));

        $response->assertStatus(403);
    });
});
