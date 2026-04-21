<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\RoleService;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(RoleService::class);
    $this->group = Group::factory()->create();
    $this->admin = $this->userWithPermissions('manage_role_group');
    // attach admin to the group so canPerform('manage', 'role', $group) passes
    $adminRole = $this->admin->roles()->whereHas('group', fn($q) => $q->where('groups.id', $this->admin->groups()->first()->id)
    )->first();
    $this->admin->groups()->attach($this->group->id, ['role_id' => $adminRole->id]);
    // remove cached data from relations
    $this->admin->refresh();

    $this->role = Role::factory()->forGroup($this->group)->create();
});

describe('RoleService - update', function () {
    // Auth
    it('prevents unauthenticated user from updating role', function () {
        $this->assertGuestDenied(fn() => $this->service->update($this->role, validRoleData()));
    });

    it('prevents user without permission from updating role', function () {
        $user = User::factory()->create();

        $this->assertUserDenied(fn() => $this->service->update($this->role, validRoleData()), $user);
    });

    it('allows authorized user to update role', function () {
        actingAs($this->admin);

        $result = $this->service->update($this->role, validRoleData([
            'name' => 'Updated Role',
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    // Validation

    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->admin);

        $data = validRoleData();
        unset($data[$field]);

        try {
            $this->service->update($this->role, $data);
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
            return;
        }

        $this->fail('ValidationException was not thrown');
    })->with(['group_id', 'name']);

    it('fails validation with invalid permission data', function (array $data) {
        actingAs($this->admin);

        try {
            $this->service->update($this->role, validRoleData($data));
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->errors();
            expect(isset($errors['permission_ids']) || isset($errors['permission_ids.0']))->toBeTrue();
        }
    })->with([
        'permission not array' => [['permission_ids' => 'invalid']],
        'invalid permission id' => [['permission_ids' => [999999]]],
    ]);

    it('fails validation when role name is taken in same group during update', function () {
        actingAs($this->admin);
        Role::factory()->create(['group_id' => $this->group->id, 'name' => 'Other Role']);

        try {
            $this->service->update($this->role, validRoleData(['name' => 'Other Role']));
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('name');
            return;
        }

        $this->fail('ValidationException was not thrown');
    });

    it('allows update when name remains the same', function () {
        actingAs($this->admin);

        $result = $this->service->update($this->role, validRoleData(['name' => $this->role->name]));

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents changing group_id during update', function () {
        actingAs($this->admin);
        $otherGroup = Group::factory()->create();

        try {
            $this->service->update($this->role, validRoleData(['group_id' => $otherGroup->id]));
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('group_id');
            return;
        }

        $this->fail('ValidationException was not thrown');
    });

    it('fails when submitting conflicting permissions', function () {
        $superAdmin = $this->userWithPermissions('manage_global_permission_global');
        actingAs($superAdmin);

        $conflictingPermissions = Permission::where('model', 'role')
            ->whereIn('scope', ['group', 'global'])
            ->pluck('id')
            ->toArray();

        try {
            $this->service->update($this->role, [
                'group_id' => $this->group->id,
                'name' => $this->role->name,
                'description' => $this->role->description,
                'default' => $this->role->default,
                'permission_ids' => $conflictingPermissions,
            ]);
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('permission_ids');
            return;
        }

        $this->fail('ValidationException was not thrown');
    });

    // Global permission protection
    it('prevents attaching global permissions without permission', function () {
        actingAs($this->admin);

        $result = $this->service->update($this->role, validRoleData([
            'permission_ids' => globalPermissions(),
        ]));

        expect($result->isError())->toBeTrue();
    });

    it('allows attaching global permissions with permission', function () {
        $superAdmin = $this->userWithPermissions('manage_global_permission_global');
        $superAdmin->groups()->attach($this->group->id, [
            'role_id' => $superAdmin->roles()->first()->id
        ]);
        $superAdmin->refresh();

        actingAs($superAdmin);

        $result = $this->service->update($this->role, validRoleData([
            'permission_ids' => globalPermissions(),
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    // Default logic

    it('unsets previous default role when updating role to default', function () {
        actingAs($this->admin);

        $existingDefault = Role::factory()
            ->forGroup($this->group)
            ->default()
            ->create();

        $this->service->update($this->role, validRoleData([
            'default' => true
        ]));

        expect($existingDefault->fresh()->default)->toBeFalse();
    });

    it('does not unset default roles in other groups', function () {
        actingAs($this->admin);

        $otherGroup = Group::factory()->create();

        $otherDefault = Role::factory()
            ->forGroup($otherGroup)
            ->default()
            ->create();

        $this->service->update($this->role, validRoleData([
            'default' => true
        ]));

        expect($otherDefault->fresh()->default)->toBeTrue();
    });

    it('cannot unset default role', function () {
        actingAs($this->admin);

        $defaultRole = Role::factory()
            ->forGroup($this->group)
            ->default()
            ->create();

        $this->service->update($defaultRole, validRoleData([
            'default' => false
        ]));

        expect($defaultRole->fresh()->default)->toBeTrue();
    });

    // Persistence

    it('updates role data in database', function () {
        actingAs($this->admin);

        $this->service->update($this->role, validRoleData([
            'name' => 'Updated Name'
        ]));

        assertDatabaseHas('roles', [
            'id' => $this->role->id,
            'name' => 'Updated Name'
        ]);
    });

    it('syncs permissions to role', function () {
        actingAs($this->admin);

        $permissions = groupPermissions();

        $result = $this->service->update($this->role, validRoleData([
            'permission_ids' => $permissions
        ]));

        expect($result->data->permissions->pluck('id')->toArray())
            ->toEqualCanonicalizing($permissions);
    });

});
