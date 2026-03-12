<?php

use App\Models\User;
use App\Services\UserService;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(UserService::class);
    $this->admin = $this->userWithPermissions('manage_user_global');
    $this->deletedUser = User::factory()->create([
        'email' => 'deactivate-1 original@example.com',
        'deleted_at' => now(),
    ]);
});

describe('UserService - restore', function () {
    // Auth
    it('prevents unauthenticated user from restoring account', function () {
        $result = $this->service->restore($this->deletedUser);

        expect($result->isError())->toBeTrue();
    });

    it('prevents user without permission from restoring account', function () {
        $user = User::factory()->create();
        actingAs($user);

        $result = $this->service->restore($this->deletedUser);

        expect($result->isError())->toBeTrue();
    });

    // Warning for non-deleted user
    it('returns warning when trying to restore a non-deleted user', function () {
        $activeUser = User::factory()->create();
        actingAs($this->admin);

        $result = $this->service->restore($activeUser);

        expect($result->isWarning())->toBeTrue();
    });

    // Persistence
    it('restores the soft deleted user', function () {
        actingAs($this->admin);

        $result = $this->service->restore($this->deletedUser);

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseHas('users', [
            'id' => $this->deletedUser->id,
            'deleted_at' => null,
        ]);
    });

    it('restores the original email after restore', function () {
        actingAs($this->admin);

        $this->service->restore($this->deletedUser);

        assertDatabaseHas('users', [
            'id' => $this->deletedUser->id,
            'email' => 'original@example.com',
        ]);
    });

});
