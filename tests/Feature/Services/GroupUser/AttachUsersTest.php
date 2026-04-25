<?php

use App\Events\GroupMember\GroupMembersAdded;
use App\Models\Group;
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
    $this->admin = $this->userWithPermissions('manage_group_user_global');
});

describe('GroupUserService - attachUsers', function () {

    it('returns warning when no user ids are provided', function () {
        actingAs($this->admin);

        $result = $this->service->attachUsers($this->group, []);

        expect($result->isWarning())->toBeTrue();
    });

    it('returns error when invalid user ids are provided', function () {
        actingAs($this->admin);

        $result = $this->service->attachUsers($this->group, [999999]);

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.failed_to_attach_users'));
    });

    it('prevents guest from attaching users', function () {
        $users = User::factory()->count(2)->create();
        $this->assertGuestDenied(fn () => $this->service->attachUsers($this->group, $users->pluck('id')->toArray()));
    });

    it('prevents user without permission from attaching users', function () {
        $users = User::factory()->count(2)->create();
        $this->assertUserDenied(fn () => $this->service->attachUsers($this->group, $users->pluck('id')->toArray()));
    });

    it('returns error when group has no default role configured', function () {
        actingAs($this->admin);

        $this->defaultRole->delete();
        $group = Group::factory()->create();
        $users = User::factory()->count(2)->create();

        $result = $this->service->attachUsers($group, $users->pluck('id')->toArray());

        expect($result->isSuccess())->toBeFalse()
            ->and($result->isError())->toBeTrue();
    });

    it('attaches users with the default role', function () {
        actingAs($this->admin);

        $users = User::factory()->count(3)->create();

        $result = $this->service->attachUsers($this->group, $users->pluck('id')->toArray());

        expect($result->isSuccess())->toBeTrue();

        foreach ($users as $user) {
            assertDatabaseHas('group_user', [
                'group_id' => $this->group->id,
                'user_id' => $user->id,
                'role_id' => $this->defaultRole->id,
            ]);
        }
    });

    it('does not detach existing users when attaching new ones', function () {
        actingAs($this->admin);

        $existingUser = User::factory()->create();
        $this->group->users()->attach($existingUser->id, ['role_id' => $this->defaultRole->id]);

        $newUser = User::factory()->create();
        $this->service->attachUsers($this->group, [$newUser->id]);

        assertDatabaseHas('group_user', [
            'group_id' => $this->group->id,
            'user_id' => $existingUser->id,
        ]);
    });

    it('does not create duplicate entries when attaching already attached user', function () {
        actingAs($this->admin);

        $user = User::factory()->create();
        $this->group->users()->attach($user->id, ['role_id' => $this->defaultRole->id]);

        $this->service->attachUsers($this->group, [$user->id]);

        expect(
            DB::table('group_user')
                ->where('group_id', $this->group->id)
                ->where('user_id', $user->id)
                ->count()
        )->toBe(1);
    });

    it('fires GroupMembersAdded event after attaching users', function () {
        Event::fake();
        actingAs($this->admin);

        $users = User::factory()->count(2)->create();

        $this->service->attachUsers($this->group, $users->pluck('id')->toArray());

        Event::assertDispatched(GroupMembersAdded::class, function ($event) {
            return $event->group->id === $this->group->id;
        });
    });

    it('does not fire GroupMembersAdded event when attach fails', function () {
        Event::fake();
        actingAs($this->admin);

        $mock = Mockery::mock($this->group)->makePartial();
        $mock->shouldReceive('users')->andThrow(new \Exception('DB failure'));

        $result = $this->service->attachUsers($mock, [User::factory()->create()->id]);

        expect($result->isSuccess())->toBeFalse();
        Event::assertNotDispatched(GroupMembersAdded::class);
    });
});
