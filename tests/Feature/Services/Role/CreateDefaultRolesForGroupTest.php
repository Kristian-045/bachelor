<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\User;
use App\Services\RoleService;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(RoleService::class);
    $this->group = Group::factory()->create();
});

describe('Role - createDefaultRolesForGroup', function () {

    it('creates an administrator role with all group scoped permissions', function () {
        $this->service->createDefaultRolesForGroup($this->group);

        $adminRole = $this->group->roles()->where('name', 'Administrátor')->first();
        $expectedPermissions = Permission::scope('group')->pluck('id')->toArray();

        expect($adminRole)->not->toBeNull()
            ->and($adminRole->permissions->pluck('id')->toArray())
            ->toEqualCanonicalizing($expectedPermissions);
    });

    it('creates a member role with no permissions', function () {
        $this->service->createDefaultRolesForGroup($this->group);

        $memberRole = $this->group->roles()->where('name', 'Člen')->first();

        expect($memberRole)->not->toBeNull()
            ->and($memberRole->permissions)->toBeEmpty();
    });

    it('sets member role as the default role', function () {
        $this->service->createDefaultRolesForGroup($this->group);

        $memberRole = $this->group->roles()->where('name', 'Člen')->first();

        expect($memberRole->default)->toBeTrue();
    });

    it('does not set administrator role as default', function () {
        $this->service->createDefaultRolesForGroup($this->group);

        $adminRole = $this->group->roles()->where('name', 'Administrátor')->first();

        expect($adminRole->default)->toBeFalse();
    });

    it('attaches authenticated user to the administrator role', function () {
        $user = User::factory()->create();
        actingAs($user);

        $this->service->createDefaultRolesForGroup($this->group);

        $adminRole = $this->group->roles()->where('name', 'Administrátor')->first();

        expect($adminRole->users->pluck('id'))->toContain($user->id);
    });
});
