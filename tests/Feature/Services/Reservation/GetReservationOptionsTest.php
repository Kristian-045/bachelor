<?php

use App\Models\Group;
use App\Models\User;
use App\Services\ReservationService;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(ReservationService::class);
});

describe('ReservationService - GetReservationOptions', function () {
    it('returns empty array for unauthenticated user', function () {
        $result = $this->service->getReserverOptions();

        expect($result)->toBeEmpty();
    });

    it('always includes the authenticated user as first option', function () {
        $user = User::factory()->create();
        actingAs($user);

        $result = $this->service->getReserverOptions();

        expect($result)->not->toBeEmpty()
            ->and($result[0]['id'])->toBe($user->id . ':' . User::class)
            ->and($result[0]['name'])->toContain($user->name);
    });

    it('returns only the user option when user has no group permissions', function () {
        $user = User::factory()->create();
        actingAs($user);

        $result = $this->service->getReserverOptions();

        expect($result)->toHaveCount(1);
    });

    it('includes all groups for admin with manage_reservation_global', function () {
        $admin = $this->userWithPermissions('manage_reservation_global');
        $groups = Group::factory()->count(3)->create();
        actingAs($admin);

        $result = $this->service->getReserverOptions();

        $groupIds = collect($result)->pluck('id');

        foreach ($groups as $group) {
            expect($groupIds)->toContain($group->id . ':' . Group::class);
        }
    });

    it('includes only groups where user has manage_reservation_group permission', function () {
        $user = User::factory()->create();
        $allowedGroup = $this->userWithPermissions('manage_reservation_group')->groups->first();
        $otherGroup = Group::factory()->create();

        // Attach user to allowed group with the correct role
        $role = $allowedGroup->roles()->whereHas('permissions', fn($q) => $q->where('code', 'manage_reservation_group')
        )->first();
        $user->groups()->attach($allowedGroup->id, ['role_id' => $role->id]);

        actingAs($user);

        $result = $this->service->getReserverOptions();

        $groupIds = collect($result)->pluck('id');

        expect($groupIds)->toContain($allowedGroup->id . ':' . Group::class)
            ->and($groupIds)->not->toContain($otherGroup->id . ':' . Group::class);
    });
});
