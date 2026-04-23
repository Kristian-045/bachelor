<?php

use App\Http\Requests\Validators\ValidatePermissionScope;
use App\Models\Permission;
use Illuminate\Support\Facades\Validator;

function makePermissionScopeValidator(array $permissionIds): \Illuminate\Validation\Validator
{
    $validator = Validator::make(['permission_ids' => $permissionIds], []);
    $validator->after(new ValidatePermissionScope);

    return $validator;
}

function permissionsForAction(string $action, string $model): object
{
    $global = Permission::where('action', $action)->where('model', $model)->where('scope', 'global')->first();
    $group = Permission::where('action', $action)->where('model', $model)->where('scope', 'group')->first();

    return (object) compact('global', 'group');
}

describe('ValidatePermissionScope', function () {
    it('passes when permission_ids is empty', function () {
        $validator = makePermissionScopeValidator([]);

        expect($validator->fails())->toBeFalse();
    });

    it('passes when permission_ids is missing', function () {
        $validator = Validator::make([], []);
        $validator->after(new ValidatePermissionScope);

        expect($validator->fails())->toBeFalse();
    });

    it('passes when all permissions have only global scope for the same action and model', function () {
        $permission = Permission::where('scope', 'global')->first();

        $validator = makePermissionScopeValidator([$permission->id]);

        expect($validator->fails())->toBeFalse();
    });

    it('passes when all permissions have only group scope for the same action and model', function () {
        $permission = Permission::where('scope', 'group')->first();

        $validator = makePermissionScopeValidator([$permission->id]);

        expect($validator->fails())->toBeFalse();
    });

    it('passes when mixing global and group scopes for different action and model combinations', function () {
        $global = Permission::where('scope', 'global')->first();
        $group = Permission::where('scope', 'group')
            ->where('action', '!=', $global->action)
            ->orWhere('model', '!=', $global->model)
            ->first();

        $validator = makePermissionScopeValidator([$global->id, $group->id]);

        expect($validator->fails())->toBeFalse();
    });

    it('fails when permissions for the same action and model have both global and group scope', function () {
        $permissions = permissionsForAction('manage', 'role');

        if (! $permissions->global || ! $permissions->group) {
            $this->markTestSkipped('No manage_role permission with both scopes seeded.');
        }

        $validator = makePermissionScopeValidator([$permissions->global->id, $permissions->group->id]);

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('permission_ids'))->toBeTrue();
    });

    it('adds a separate error for each conflicting action and model combination', function () {
        $rolePerms = permissionsForAction('manage', 'role');
        $reservationPerms = permissionsForAction('manage', 'reservation');

        if (! $rolePerms->global || ! $rolePerms->group || ! $reservationPerms->global || ! $reservationPerms->group) {
            $this->markTestSkipped('Required permissions with both scopes not seeded.');
        }

        $validator = makePermissionScopeValidator([
            $rolePerms->global->id,
            $rolePerms->group->id,
            $reservationPerms->global->id,
            $reservationPerms->group->id,
        ]);

        expect($validator->errors()->get('permission_ids'))->toHaveCount(2);
    });
});
