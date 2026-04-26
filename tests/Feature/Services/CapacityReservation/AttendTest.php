<?php

use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\User;
use App\Services\CapacityReservationService;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(CapacityReservationService::class);
    $this->admin = $this->userWithPermissions('manage_capacity_reservation_global');
    $this->user = User::factory()->create();

    $this->reservation = Reservation::factory()->upcoming()->capacity()->create();
    $this->capacityReservation = CapacityReservation::factory()->create([
        'reservation_id' => $this->reservation->id,
        'max_people' => 10,
    ]);
});

describe('CapacityReservationService - attend', function () {

    it('prevents guest from attending', function () {
        $result = $this->service->attend($this->capacityReservation, $this->user);

        expect($result->isSuccess())->toBeFalse();
    });

    it('prevents managing attendance for another user without permission', function () {
        $otherUser = User::factory()->create();
        actingAs($this->user);

        $result = $this->service->attend($this->capacityReservation, $otherUser);

        expect($result->isSuccess())->toBeFalse();
    });

    it('allows user to attend for themselves', function () {
        actingAs($this->user);

        $result = $this->service->attend($this->capacityReservation, $this->user);

        expect($result->isSuccess())->toBeTrue()
            ->and($this->capacityReservation->attendees()->where('user_id', $this->user->id)->exists())->toBeTrue();
    });

    it('allows managing attendance for another user with permission', function () {
        actingAs($this->admin);

        $result = $this->service->attend($this->capacityReservation, $this->user);

        expect($result->isSuccess())->toBeTrue()
            ->and($this->capacityReservation->attendees()->where('user_id', $this->user->id)->exists())->toBeTrue();
    });

    it('prevents attending when already attending', function () {
        actingAs($this->user);
        $this->capacityReservation->attendees()->attach($this->user->id);

        $result = $this->service->attend($this->capacityReservation, $this->user);

        expect($result->isSuccess())->toBeFalse();
    });

    it('prevents attending when reservation is full', function () {
        actingAs($this->user);

        $this->capacityReservation->update(['max_people' => 5]);

        $users = User::factory(5)->create();
        $users->each(fn ($u) => $this->capacityReservation->attendees()->attach($u->id));

        $result = $this->service->attend($this->capacityReservation, $this->user);

        expect($result->isSuccess())->toBeFalse();
    });

    it('prevents attending a capacity reservation attached to a template', function () {
        actingAs($this->user);

        $template = \App\Models\ReservationTemplate::factory()->create();
        $templateCapacity = CapacityReservation::create([
            'reservation_template_id' => $template->id,
            'max_people' => 10,
        ]);

        $result = $this->service->attend($templateCapacity, $this->user);

        expect($result->isSuccess())->toBeFalse()
            ->and($result->status)->toBe('warning')
            ->and($result->message)->toBe(__('toast.cannot_attend_template'));
    });
});
