<?php

use App\Models\Group;
use App\Models\User;
use App\Services\ReservationTemplateService;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(ReservationTemplateService::class);
});

describe('ReservationTemplate - getReserverOptions', function () {
    it('returns empty array for unauthenticated user', function () {
        $result = $this->service->getReserverOptions();

        expect($result)->toBeEmpty();
    });

     it('includes group for user with manage_reservation_template_group permission', function () {
        $user = $this->userWithPermissions('manage_reservation_template_group');
        $group = $user->groups()->sole();
        actingAs($user);

        $result = $this->service->getReserverOptions();

        expect(collect($result)->pluck('id'))
            ->toHaveCount(1)
            ->toContain($group->id . ':' . Group::class);
    });

    it('includes self and all groups for admin with global permission', function () {
        $admin = $this->userWithPermissions('manage_reservation_template_global');
        $groups = Group::factory()->count(3)->create();
        actingAs($admin);

        $result = $this->service->getReserverOptions();
        $ids = collect($result)->pluck('id');

        expect($ids)->toContain($admin->id . ':' . User::class);
        foreach ($groups as $group) {
            expect($ids)->toContain($group->id . ':' . Group::class);
        }
    });

    it('does not include groups the user has no permission for', function () {
        $user = $this->userWithPermissions('manage_reservation_template_group');
        $otherGroup = Group::factory()->create();
        actingAs($user);

        $result = $this->service->getReserverOptions();

        expect(collect($result)->pluck('id'))
            ->not->toContain($otherGroup->id . ':' . Group::class);
    });

});
