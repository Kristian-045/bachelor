<?php

use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\ReservationAttendee;
use App\Models\ReservationTemplate;
use App\Models\User;
use App\Policies\CapacityReservationPolicy;

describe('CapacityReservationPolicy', function () {
    beforeEach(fn() => $this->policy = new CapacityReservationPolicy());

    it('requires global permissions', function ($action, $args = []) {
        $res = Reservation::factory()->capacity()->create();
        expect($this->policy)->toRequirePermissions(['manage_capacity_reservation_global'])->forAction($action, $args ?: [$res]);
    })->with(['store', 'edit', 'update', 'delete', 'manageAttendees']);

    it('requires group permissions', function () {
        expect($this->policy)->toRequirePermissions(['manage_capacity_reservation_group'], false)
            ->forAction('manageAttendees', function ($user) {
                $group = $user?->groups?->first() ?? Group::factory()->create();
                $res = Reservation::factory()->create(['reserver_type' => Group::class, 'reserver_id' => $group->id]);
                return [$res];
            });
    });

    it('manages attendees', function ($action, $args) {
        $user = User::factory()->create();
        $res = Reservation::factory()->capacity()->create();
        $capRes = CapacityReservation::factory()->forReservation($res)->create();
        
        expect($this->policy->$action($user, ...$args($user, $capRes)))->toBeTrue();
    })->with([
        ['attend', fn($u, $cr) => [$cr, $u]],
        ['removeAttend', function($u, $cr) {
             $a = new ReservationAttendee(['user_id' => $u->id, 'capacity_reservation_id' => $cr->id]);
             $a->save();
             return [$a, $cr];
        }],
    ]);

    it('handles different model parents', function ($method, $factoryState) {
        $user = $this->userWithGlobalPermissions(['manage_capacity_reservation_global']);
        $capRes = CapacityReservation::factory()->state($factoryState)->create();
        expect($this->policy->manageAttendees($user, $capRes))->toBeTrue();
    })->with([
        ['reservation', fn() => ['reservation_id' => Reservation::factory()->capacity()->create()->id, 'reservation_template_id' => null]],
        ['template', fn() => ['reservation_template_id' => ReservationTemplate::factory()->create()->id, 'reservation_id' => null]],
    ]);

    it('allows view for everyone', function () {
        expect($this->policy)->toAllowGuest('view', [Reservation::factory()->capacity()->create()]);
    });
});
