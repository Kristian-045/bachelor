<?php

use App\Models\User;
use App\Policies\UserPolicy;

describe('UserPolicy', function () {
    beforeEach(fn () => $this->policy = new UserPolicy);

    it('requires permissions for user actions', function ($action, $permissions, $args = []) {
        expect($this->policy)->toRequirePermissions($permissions)->forAction($action, $args);
    })->with([
        ['manageAny', ['manage_user_global', 'view_user_global']],
        ['view', ['manage_user_global', 'view_user_global'], fn () => [User::factory()->create()]],
        ['create', ['manage_user_global']],
        ['update', ['manage_user_global'], fn () => [User::factory()->create()]],
        ['delete', ['manage_user_global'], fn () => [User::factory()->create()]],
        ['restore', ['manage_user_global'], fn () => [User::factory()->create(['deleted_at' => now()])]],
    ]);

    it('allows self access', function ($action, $args) {
        $user = User::factory()->create();
        expect($this->policy->$action($user, ...$args($user)))->toBeTrue();
    })->with([
        ['view', fn ($u) => [$u]],
        ['update', fn ($u) => [$u]],
        ['delete', fn ($u) => [$u]],
    ]);

    it('denies management of trashed users', function ($action) {
        $admin = $this->userWithGlobalPermissions(['manage_user_global']);
        $activeUser = User::factory()->create();
        expect($this->policy->$action($admin, $activeUser))->toBeFalse();
    })->with([
        'restore',
    ]);

    it('denies update or delete for trashed users', function ($action) {
        $admin = $this->userWithGlobalPermissions(['manage_user_global']);
        $trashedUser = User::factory()->create(['deleted_at' => now()]);
        expect($this->policy->$action($admin, $trashedUser))->toBeFalse();
    })->with(['update', 'delete']);
});
