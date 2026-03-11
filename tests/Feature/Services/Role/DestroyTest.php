<?php

use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use App\Services\RoleService;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(RoleService::class);
    $this->group = Group::factory()->create();
    $this->admin = $this->userWithPermissions('manage_role_group');
    $adminRole = $this->admin->roles()
        ->whereHas('group',
            fn($q) => $q->where('groups.id', $this->admin->groups()->first()->id)
        )->first();
    $this->admin->groups()->attach($this->group->id, ['role_id' => $adminRole->id]);
    $this->admin->refresh();
    $this->role = Role::factory()->forGroup($this->group)->create();
});

describe('RoleService - destroy', function () {
    it('prevents unauthenticated user from deleting role', function () {
        $result = $this->service->destroy($this->role);

        expect($result->isError())->toBeTrue();
        assertDatabaseHas('roles', ['id' => $this->role->id]);
    });

    it('prevents user without manage_role permission from deleting role', function () {
        $user = User::factory()->create();
        actingAs($user);

        $result = $this->service->destroy($this->role);

        expect($result->isError())->toBeTrue();
        assertDatabaseHas('roles', ['id' => $this->role->id]);
    });

    it('allows user with manage_role permission to delete role', function () {
        actingAs($this->admin);

        $result = $this->service->destroy($this->role);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('roles', ['id' => $this->role->id]);
    });

    it('returns warning when trying to delete the default role', function () {
        actingAs($this->admin);

        $defaultRole = Role::factory()->forGroup($this->group)->default()->create();

        $result = $this->service->destroy($defaultRole);

        expect($result->isWarning())->toBeTrue();
        assertDatabaseHas('roles', ['id' => $defaultRole->id]);
    });

});
