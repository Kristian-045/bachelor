<?php

use App\Models\Guest;
use App\Policies\GuestPolicy;

describe('GuestPolicy', function () {
    beforeEach(fn () => $this->policy = new GuestPolicy);

    it('requires permissions for guest actions', function ($action, $permissions, $args = []) {
        expect($this->policy)->toRequirePermissions($permissions)->forAction($action, $args);
    })->with([
        ['manageAny', ['manage_guest_global', 'view_guest_global']],
        ['view', ['manage_guest_global', 'view_guest_global'], fn () => [Guest::factory()->create()]],
        ['create', ['manage_guest_global']],
        ['update', ['manage_guest_global'], fn () => [Guest::factory()->create()]],
        ['delete', ['manage_guest_global'], fn () => [Guest::factory()->create()]],
        ['restore', ['manage_guest_global'], fn () => [Guest::factory()->create(['deleted_at' => now()])]],
    ]);

    it('denies update or delete for trashed guest', function () {
        $userManage = $this->userWithGlobalPermissions(['manage_guest_global']);
        $guest = Guest::factory()->create(['deleted_at' => now()]);

        expect($this->policy->update($userManage, $guest))->toBeFalse()
            ->and($this->policy->delete($userManage, $guest))->toBeFalse();
    });
});
