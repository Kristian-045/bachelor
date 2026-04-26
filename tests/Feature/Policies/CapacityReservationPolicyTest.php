<?php

use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\ReservationAttendee;
use App\Models\ReservationTemplate;
use App\Models\User;
use App\Policies\CapacityReservationPolicy;

describe('CapacityReservationPolicy', function () {
    beforeEach(fn () => $this->policy = new CapacityReservationPolicy);

    it('requires global permissions', function ($action, $args = []) {
        $res = Reservation::factory()->upcoming()->capacity()->create();
        expect($this->policy)->toRequirePermissions(['manage_capacity_reservation_global'])->forAction($action, $args ?: [$res]);
    })->with(['store', 'edit', 'update', 'delete', 'manageAttendees']);

    it('requires group permissions', function () {
        expect($this->policy)->toRequirePermissions(['manage_capacity_reservation_group'], false)
            ->forAction('manageAttendees', function ($user) {
                $group = $user?->groups?->first() ?? Group::factory()->create();
                $res = Reservation::factory()->upcoming()->create(['reserver_type' => Group::class, 'reserver_id' => $group->id]);

                return [$res];
            });
    });

    it('manages attendees', function ($action, $args) {
        $user = User::factory()->create();
        $res = Reservation::factory()->upcoming()->capacity()->create();
        $capRes = CapacityReservation::factory()->forReservation($res)->create();

        expect($this->policy->$action($user, ...$args($user, $capRes)))->toBeTrue();
    })->with([
        ['attend', fn ($u, $cr) => [$cr, $u]],
        ['removeAttend', function ($u, $cr) {
            $a = new ReservationAttendee(['user_id' => $u->id, 'capacity_reservation_id' => $cr->id]);
            $a->save();

            return [$a, $cr];
        }],
    ]);

    it('handles different model parents', function ($method, $factoryState) {
        $user = $this->userWithGlobalPermissions(['manage_capacity_reservation_global']);
        
        $resId = null;
        if (str_contains(json_encode($factoryState()), 'reservation_id')) {
             $resId = Reservation::factory()->upcoming()->capacity()->create()->id;
        }

        $capRes = CapacityReservation::factory()->state(function() use ($factoryState, $resId) {
             $state = $factoryState();
             if ($resId) {
                 $state['reservation_id'] = $resId;
             }
             return $state;
        })->create();

        expect($this->policy->manageAttendees($user, $capRes))->toBeTrue();
    })->with([
        ['reservation', fn () => ['reservation_id' => 1, 'reservation_template_id' => null]],
        ['template', fn () => ['reservation_template_id' => ReservationTemplate::factory()->create()->id, 'reservation_id' => null]],
    ]);

    it('allows view for everyone', function () {
        expect($this->policy)->toAllowGuest('view', [Reservation::factory()->upcoming()->capacity()->create()]);
    });

    it('denies managing past reservations without manage_old permission', function ($action, $args) {
        $user = User::factory()->create();
        $res = Reservation::factory()->past()->capacity()->create();
        $capRes = CapacityReservation::factory()->forReservation($res)->create();

        expect($this->policy->$action($user, ...$args($user, $capRes)))->toBeFalse();
    })->with([
        ['attend', fn ($u, $cr) => [$cr, $u]],
        ['manageAttendees', fn ($u, $cr) => [$cr]],
        ['removeAttend', function ($u, $cr) {
            $a = new ReservationAttendee(['user_id' => $u->id, 'capacity_reservation_id' => $cr->id]);
            $a->save();
            return [$a, $cr];
        }],
    ]);

    it('allows managing past reservations with manage_old permission', function ($action, $args) {
        $user = $this->userWithGlobalPermissions(['manage_reservation_global', 'manage_old_reservation_global', 'manage_capacity_reservation_global']);
        $res = Reservation::factory()->past()->capacity()->create();
        $capRes = CapacityReservation::factory()->forReservation($res)->create();

        expect($this->policy->$action($user, ...$args($user, $capRes)))->toBeTrue();
    })->with([
        ['attend', fn ($u, $cr) => [$cr, $u]],
        ['manageAttendees', fn ($u, $cr) => [$cr]],
        ['removeAttend', function ($u, $cr) {
            $a = new ReservationAttendee(['user_id' => $u->id, 'capacity_reservation_id' => $cr->id]);
            $a->save();
            return [$a, $cr];
        }],
    ]);
});
