<?php

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use App\Policies\ReservationPolicy;
use App\Data\ReservationType;
use App\Services\SettingService;

describe('ReservationPolicy', function () {
    beforeEach(fn() => $this->policy = new ReservationPolicy());

    it('authorizes global actions', function ($action, $permissions, $args = []) {
        expect($this->policy)->toRequirePermissions($permissions)->forAction($action, $args);
    })->with([
        ['manageAny', ['manage_reservation_global']],
        ['store', ['manage_reservation_global'], [['type' => ReservationType::Normal->value, 'reserver_type' => User::class, 'reserver_id' => 1]] ],
        ['edit', ['manage_reservation_global'], fn() => [Reservation::factory()->create(['start_time' => now()->addDay()])] ],
        ['update', ['manage_reservation_global'], fn() => [['type' => ReservationType::Normal->value, 'reserver_type' => User::class, 'reserver_id' => 1], Reservation::factory()->create(['start_time' => now()->addDay()])] ],
        ['delete', ['manage_reservation_global'], fn() => [Reservation::factory()->create(['start_time' => now()->addDay()])] ],
    ]);

    it('authorizes group actions', function () {
        $group = Group::factory()->create();
        $user = $this->userWithPermissions(['manage_reservation_group'], $group);
        expect($this->policy->manageAny($user))->toBeTrue()
            ->and($this->policy->create($user, ['reserver_type' => Group::class, 'reserver_id' => $group->id]))->toBeTrue();
    });

    it('allows self access', function ($action, $args) {
        $user = User::factory()->create();
        expect($this->policy->$action($user, ...$args($user)))->toBeTrue();
    })->with([
        ['create', fn($u) => [['reserver_id' => $u->id, 'reserver_type' => User::class]] ],
        ['store', fn($u) => [['reserver_id' => $u->id, 'reserver_type' => User::class, 'type' => ReservationType::Normal->value]] ],
        ['edit', fn($u) => [Reservation::factory()->create(['reserver_id' => $u->id, 'reserver_type' => User::class, 'start_time' => now()->addDay()])] ],
    ]);

    describe('Guest & Visibility', function () {
        it('allows guest access', function ($action, $args) {
             expect($this->policy)->toAllowGuest($action, $args);
        })->with([
            ['view', fn() => [Reservation::factory()->make(['type' => ReservationType::Capacity])]],
            ['store', [['type' => ReservationType::Normal->value, 'reserver_type' => Guest::class], true]],
        ]);

        it('resolves tokens', function () {
            $reservation = Reservation::factory()->create(['type' => ReservationType::Normal, 'token' => bcrypt('tok')]);
            expect($this->policy->view(null, $reservation, 'tok'))->toBeTrue();
        });
    });

    it('respects restrictions', function () {
        $user = User::factory()->create();
        $pastRes = Reservation::factory()->create(['reserver_id' => $user->id, 'reserver_type' => User::class, 'start_time' => now()->subDay()]);
        
        // Past
        expect($this->policy->edit($user, $pastRes))->toBeFalse();
        
        // Window
        $service = mock(SettingService::class);
        $service->shouldReceive('get')->andReturn(30);
        app()->instance(SettingService::class, $service);
        $windowRes = Reservation::factory()->create(['reserver_id' => $user->id, 'reserver_type' => User::class, 'start_time' => now()->addMinutes(10)]);
        expect($this->policy->edit($user, $windowRes))->toBeFalse();
    });

    it('delegates to type policy', function () {
        $user = $this->userWithGlobalPermissions(['manage_reservation_global']);
        $data = ['type' => ReservationType::Capacity->value, 'reserver_type' => User::class, 'reserver_id' => $user->id];
        expect($this->policy->store($user, $data))->toBeFalse(); // Needs capacity perm
    });
});
