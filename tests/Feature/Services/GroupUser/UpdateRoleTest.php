<?php

use App\Events\GroupMember\GroupMemberUpdated;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use App\Models\User;
use App\Services\GroupUserService;
use Illuminate\Support\Facades\Event;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GroupUserService::class);
    $this->group = Group::factory()->create();
    $this->defaultRole = Role::factory()->for($this->group)->create(['default' => true]);
    $this->newRole = Role::factory()->for($this->group)->create(['default' => false]);
    $this->user = User::factory()->create();

    $this->groupUser = GroupUser::factory()
        ->forGroup($this->group)
        ->forUser($this->user)
        ->forRole($this->defaultRole)
        ->create();

    $this->admin = $this->userWithPermissions('manage_group_user_global');
});

describe('GroupUserService - updateRole', function () {

    it('prevents guest from updating role', function () {
        $this->assertGuestDenied(fn () => $this->service->updateRole($this->groupUser, $this->newRole->id));
    });

    it('prevents user without permission from updating role', function () {
        $this->assertUserDenied(fn () => $this->service->updateRole($this->groupUser, $this->newRole->id));
    });

    it('updates the role of a group user', function () {
        actingAs($this->admin);

        $result = $this->service->updateRole($this->groupUser, $this->newRole->id);

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseHas('group_user', [
            'id' => $this->groupUser->id,
            'role_id' => $this->newRole->id,
        ]);
    });

    it('fires GroupMemberUpdated event after updating role', function () {
        Event::fake();
        actingAs($this->admin);

        $this->service->updateRole($this->groupUser, $this->newRole->id);

        Event::assertDispatched(GroupMemberUpdated::class, function ($event) {
            return $event->group_user->id === $this->groupUser->id;
        });
    });

    it('does not fire GroupMemberUpdated event when update fails', function () {
        Event::fake();
        actingAs($this->admin);

        $mock = Mockery::mock($this->groupUser)->makePartial();
        $mock->shouldReceive('update')->andThrow(new Exception('DB failure'));

        $result = $this->service->updateRole($mock, $this->newRole->id);

        expect($result->isSuccess())->toBeFalse();
        Event::assertNotDispatched(GroupMemberUpdated::class);
    });

    it('fails when role does not belong to the group', function () {
        actingAs($this->admin);

        $otherGroup = Group::factory()->create();
        $foreignRole = Role::factory()->for($otherGroup)->create();

        $result = $this->service->updateRole($this->groupUser, $foreignRole->id);

        expect($result->isSuccess())->toBeFalse();
    });
});
