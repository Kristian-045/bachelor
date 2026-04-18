<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\RoleService;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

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
});

describe('RoleService - store', function () {
    // Auth
    it('prevents unauthenticated user from creating role', function () {
        $result = $this->service->store(validRoleData());

        expect($result->isError())->toBeTrue();
    });

    it('prevents user without manage_role permission from creating role', function () {
        $user = User::factory()->create();
        actingAs($user);

        $result = $this->service->store(validRoleData());

        expect($result->isError())->toBeTrue();
    });

    it('allows user with manage_role permission to create role', function () {
        actingAs($this->admin);

        $result = $this->service->store(validRoleData());

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents user from attaching global permissions without manage_global_permission', function () {
        actingAs($this->admin);

        $result = $this->service->store(validRoleData([
            'permission_ids' => globalPermissions(),
        ]));

        expect($result->isError())->toBeTrue();
    });

    it('allows user with manage_global_permission to attach global permissions', function () {
        $superAdmin = $this->userWithPermissions('manage_global_permission_global');
        $superAdminRole = $superAdmin->roles()->first();
        $superAdmin->groups()->attach($this->group->id, ['role_id' => $superAdminRole->id]);
        $superAdmin->unsetRelation('groups');
        actingAs($superAdmin);

        $result = $this->service->store(validRoleData([
            'permission_ids' => globalPermissions(),
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    // Validation
    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->admin);
        $data = validRoleData();
        unset($data[$field]);

        expect(fn() => $this->service->store($data))->toThrow(ValidationException::class);
    })->with(['group_id', 'name']);

    it('fails validation with invalid foreign keys', function (array $data) {
        actingAs($this->admin);

        expect(fn() => $this->service->store(validRoleData($data)))
            ->toThrow(ValidationException::class);

    })->with([
        'invalid group' => [['group_id' => 9999]],
        'invalid permission' => [['permission_ids' => [999999]]],
    ]);

    it('fails validation when role name is already taken in the same group', function () {
        actingAs($this->admin);
        Role::factory()->create(['group_id' => $this->group->id, 'name' => 'Existing Role']);

        expect(fn() => $this->service->store(validRoleData(['name' => 'Existing Role'])))
            ->toThrow(ValidationException::class);
    });

    it('allows same role name in different groups', function () {
        actingAs($this->admin);
        $otherGroup = Group::factory()->create();
        Role::factory()->create(['group_id' => $otherGroup->id, 'name' => 'Existing Role']);

        $result = $this->service->store(validRoleData(['name' => 'Existing Role']));

        expect($result->isSuccess())->toBeTrue();
    });

    it('fails when submitting conflicting permissions', function () {
        $superAdmin = $this->userWithPermissions('manage_global_permission_global');
        actingAs($superAdmin);

        // Take one global + one group permission for the same action_model
        $conflictingPermissions = Permission::where('model', 'role')
            ->whereIn('scope', ['group', 'global'])
            ->pluck('id')
            ->toArray();

        expect(fn() => $this->service->store(validRoleData([
            'permission_ids' => $conflictingPermissions,
        ])))->toThrow(ValidationException::class);
    });

    // Default role behavior
    it('unsets previous default role when creating a new default role', function () {
        actingAs($this->admin);

        $existingDefault = Role::factory()->forGroup($this->group)->default()->create();

        $this->service->store(validRoleData(['default' => true]));

        expect($existingDefault->fresh()->default)->toBeFalse();
    });

    it('does not unset other default roles when creating a non-default role', function () {
        actingAs($this->admin);

        $existingDefault = Role::factory()->forGroup($this->group)->default()->create();

        $this->service->store(validRoleData(['default' => false]));

        expect($existingDefault->fresh()->default)->toBeTrue();
    });

    it('does not unset default role in other groups', function () {
        actingAs($this->admin);

        $otherGroup = Group::factory()->create();
        $otherDefault = Role::factory()->forGroup($otherGroup)->default()->create();

        $this->service->store(validRoleData(['default' => true]));

        expect($otherDefault->fresh()->default)->toBeTrue();
    });

    // Persistence
    it('persists role to the database', function () {
        actingAs($this->admin);

        $this->service->store(validRoleData(['name' => 'Member']));

        assertDatabaseHas('roles', [
            'group_id' => $this->group->id,
            'name' => 'Member',
        ]);
    });

    it('syncs permissions to the role', function () {
        actingAs($this->admin);

        $permissions = groupPermissions();
        $result = $this->service->store(validRoleData([
            'permission_ids' => $permissions,
        ]));

        expect($result->data->permissions->pluck('id')->toArray())
            ->toEqualCanonicalizing($permissions);
    });

    it('creates role with no permissions when permission_ids is empty', function () {
        actingAs($this->admin);

        $result = $this->service->store(validRoleData(['permission_ids' => []]));

        expect($result->data->permissions)->toBeEmpty();
    });

});
