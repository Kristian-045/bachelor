<?php

use App\Models\Permission;
use App\Models\User;

expect()->extend('toRequirePermissions', function (array $permissions, bool $isGlobal = true) {
    $this->permissions = $permissions;
    $this->isGlobal = $isGlobal;
    $this->leakExclusions = [];
    return $this;
});

expect()->extend('withLeakExclusions', function (array $permissions) {
    $this->leakExclusions = $permissions;
    return $this;
});

expect()->extend('forAction', function (string $action, array|Closure $args = []) {
    $policy = $this->value;
    $permissions = $this->permissions;
    $isGlobal = $this->isGlobal;
    $leakExclusions = $this->leakExclusions;
    $test = test();

    $callPolicy = function ($user, $actionArgs) use ($policy, $action) {
        try {
            return $policy->$action($user, ...$actionArgs);
        } catch (\TypeError $e) {
            if ($user === null && str_contains($e->getMessage(), 'must be of type App\Models\User, null given')) {
                return false;
            }
            throw $e;
        }
    };

    $getArgs = function ($user) use ($args) {
        return $args instanceof Closure ? $args($user) : $args;
    };

    // 1. Golden Path
    $userWithPerm = $isGlobal
        ? $test->userWithGlobalPermissions($permissions)
        : $test->userWithPermissions($permissions);

    $actionArgs = $getArgs($userWithPerm);
    expect($callPolicy($userWithPerm, $actionArgs))
        ->toBeTrue("Action {$action} should be ALLOWED for user with permissions: " . implode(', ', $permissions));

    // 2. Unprivileged User
    $unprivilegedUser = User::factory()->create();
    $actionArgs = $getArgs($unprivilegedUser);
    expect($callPolicy($unprivilegedUser, $actionArgs))
        ->toBeFalse("Action {$action} should be DENIED for unprivileged user");

    // 3. Leak Check
    $allPerms = Permission::pluck('code')->toArray();
    $unrelatedPerm = collect($allPerms)
        ->diff($permissions)
        ->diff($leakExclusions)
        ->first() ?? 'unrelated_permission';
    
    $userWithWrongPerm = $test->userWithGlobalPermissions([$unrelatedPerm]);
    $actionArgs = $getArgs($userWithWrongPerm);
    expect($callPolicy($userWithWrongPerm, $actionArgs))
        ->toBeFalse("Action {$action} should be DENIED for user with unrelated permission: {$unrelatedPerm}");

    // 4. Guest Check
    $actionArgs = $getArgs(null);
    expect($callPolicy(null, $actionArgs))
        ->toBeFalse("Action {$action} should be DENIED for guest (null user)");

    return $this;
});

expect()->extend('toAllowGuest', function (string $action, array|Closure $args = []) {
    $policy = $this->value;
    $actionArgs = $args instanceof Closure ? $args(null) : $args;
    expect($policy->$action(null, ...$actionArgs))->toBeTrue("Action {$action} should be ALLOWED for guest");
    return $this;
});
