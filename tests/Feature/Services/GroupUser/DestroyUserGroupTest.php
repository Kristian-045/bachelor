<?php

use App\Events\GroupMember\GroupMemberDeleted;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use App\Models\User;
use App\Services\GroupUserService;
use Illuminate\Support\Facades\Event;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GroupUserService::class);
    $this->group = Group::factory()->create();
    $this->role = Role::factory()->for($this->group)->create(['default' => true]);
    $this->member = User::factory()->create();

    $this->groupUser = GroupUser::factory()
        ->forGroup($this->group)
        ->forUser($this->member)
        ->forRole($this->role)
        ->create();

    $this->admin = $this->userWithPermissions('manage_group_user_global');
});

describe('GroupUserService - destroyUser', function () {

    it('prevents guest from removing user from group', function () {
        $this->assertGuestDenied(fn() => $this->service->destroyUserGroup($this->groupUser));
    });

    it('prevents user without permission from removing another user from group', function () {
        $otherUser = User::factory()->create();
        actingAs($otherUser);

        $result = $this->service->destroyUserGroup($this->groupUser);

        expect($result->isSuccess())->toBeFalse()
            ->and($result->isError())->toBeTrue();
    });

    it('allows admin to remove another user from group', function () {
        actingAs($this->admin);

        $result = $this->service->destroyUserGroup($this->groupUser);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('group_user', ['id' => $this->groupUser->id]);
    });

    it('allows user to remove themselves from group', function () {
        actingAs($this->member);

        $result = $this->service->destroyUserGroup($this->groupUser);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('group_user', ['id' => $this->groupUser->id]);
    });

    it('does not remove other members when a user leaves the group', function () {
        actingAs($this->admin);

        $otherMember = User::factory()->create();
        $this->group->users()->attach($otherMember->id, ['role_id' => $this->role->id]);
        $otherGroupUser = GroupUser::where('group_id', $this->group->id)
            ->where('user_id', $otherMember->id)
            ->first();

        $this->service->destroyUserGroup($this->groupUser);

        assertDatabaseHas('group_user', ['id' => $otherGroupUser->id]);
    });

    it('fires GroupMemberDeleted event before deleting the record', function () {
        Event::fake();
        actingAs($this->admin);

        $expectedData = $this->groupUser->toArray();

        $this->service->destroyUserGroup($this->groupUser);

        Event::assertDispatched(GroupMemberDeleted::class, function ($event) use ($expectedData) {
            return $event->group_user['id'] === $expectedData['id'];
        });
    });

    it('does not fire GroupMemberDeleted event when deletion fails', function () {
        Event::fake();
        actingAs($this->admin);

        $mock = Mockery::mock($this->groupUser)->makePartial();
        $mock->shouldReceive('delete')->andThrow(new \Exception('DB failure'));

        $result = $this->service->destroyUserGroup($mock);

        expect($result->isSuccess())->toBeFalse();
        Event::assertNotDispatched(GroupMemberDeleted::class);
    });
});
