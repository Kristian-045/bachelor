<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\User;
use App\Policies\GroupPolicy;

describe('GroupPolicy', function () {
    beforeEach(fn () => $this->policy = new GroupPolicy);

    it('allows viewAny for anyone', function () {
        expect($this->policy->viewAny(User::factory()->create()))->toBeTrue();
    });

    it('requires permissions for global actions', function ($action, $permissions, $args = []) {
        expect($this->policy)->toRequirePermissions($permissions)->forAction($action, $args);
    })->with([
        ['manageAny', ['create_group_global', 'update_group_global', 'delete_group_global', 'restore_group_global']],
        ['create', ['create_group_global']],
        ['update', ['update_group_global'], fn () => [Group::factory()->create()]],
        ['delete', ['delete_group_global'], fn () => [Group::factory()->create()]],
        ['restore', ['restore_group_global'], fn () => [Group::factory()->create(['deleted_at' => now()])]],
        ['view', ['view_hidden_group_global'], fn () => [Group::factory()->create(['is_public' => false])]],
    ]);

    it('requires group permissions', function ($action, $permission, $args) {
        expect($this->policy)->toRequirePermissions([$permission], false)
            ->withLeakExclusions(['create_group_global', 'update_group_global', 'delete_group_global', 'restore_group_global'])
            ->forAction($action, $args);
    })->with([
        ['manageAny', 'manage_group_user_group', []],
        ['manage_users', 'manage_group_user_group', function ($u) {
            $group = $u?->groups?->first() ?? Group::factory()->create();

            return [$group];
        }],
        ['manage_roles', 'manage_role_group', function ($u) {
            $group = $u?->groups?->first() ?? Group::factory()->create();
            $groupPerm = Permission::where('scope', 'group')->first();

            return [$group, [$groupPerm->id]];
        }],
    ]);

    it('manages public visibility', function () {
        $publicGroup = Group::factory()->create(['is_public' => true]);
        expect($this->policy)->toAllowGuest('view', [$publicGroup]);
    });

    it('manages global role assignment', function () {
        $group = Group::factory()->create();
        $globalPerm = Permission::where('scope', 'global')->first();
        expect($this->policy)->toRequirePermissions(['manage_global_permission_global'])->forAction('manage_roles', [$group, [$globalPerm->id]]);
    });
});
