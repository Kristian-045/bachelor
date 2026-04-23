<?php

use App\Models\Group;
use App\Models\User;
use App\Services\GroupService;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GroupService::class);
    $this->admin = $this->userWithPermissions('restore_group_global');
    $this->deletedGroup = Group::factory()->create([
        'deleted_at' => now(),
    ]);
});

describe('GroupService - restore', function () {
    // Auth
    it('prevents unauthenticated user from restoring group', function () {
        $this->assertGuestDenied(fn () => $this->service->restore($this->deletedGroup));
    });

    it('prevents user without permission from restoring group', function () {
        $user = User::factory()->create();

        $this->assertUserDenied(fn () => $this->service->restore($this->deletedGroup), $user);
    });

    // Persistence
    it('restores the soft deleted group', function () {
        actingAs($this->admin);

        $result = $this->service->restore($this->deletedGroup);

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseHas('groups', [
            'id' => $this->deletedGroup->id,
            'deleted_at' => null,
        ]);
    });
});
