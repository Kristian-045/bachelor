<?php

namespace Tests\Feature\Services;

use App\Models\Group;
use App\Models\Guest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\ReserverSearchService;

beforeEach(function () {
    $this->service = app(ReserverSearchService::class);
});

describe('ReserverSearchService', function () {
    it('searches only for public groups when no user is provided', function () {
        $publicGroup = Group::factory()->create(['name' => 'Public Group', 'is_public' => true]);
        $privateGroup = Group::factory()->create(['name' => 'Private Group', 'is_public' => false]);

        $results = $this->service->search(null, 'Group');

        expect($results)->toHaveCount(1)
            ->and($results->first()['name'])->toBe('Public Group');
    });

    it('returns all types when user has global manage permission', function () {
        $user = User::factory()->create();
        $group = Group::factory()->create();
        $permission = Permission::firstOrCreate(['code' => 'manage_reservation_global'], [
            'name' => 'Manage Reservation',
            'action' => 'manage',
            'model' => 'reservation',
            'scope' => 'global',
        ]);
        $role = Role::factory()->create(['group_id' => $group->id]);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role, ['group_id' => $group->id]);

        $otherUser = User::factory()->create(['name' => 'Other User']);
        $targetGroup = Group::factory()->create(['name' => 'Test Group']);
        $guest = Guest::factory()->create(['name' => 'Test Guest']);

        $results = $this->service->search($user, 'Test');

        $names = collect($results)->pluck('name')->toArray();
        expect($names)->toContain('Test Group')
            ->and($names)->toContain('Test Guest');

        $userResults = $this->service->search($user, 'Other');
        expect(collect($userResults)->pluck('name'))->toContain('Other User');
    });

    it('filters users and groups for non-global managers', function () {
        $user = User::factory()->create(['name' => 'Current User']);
        $otherUser = User::factory()->create(['name' => 'Other User']);
        $group = Group::factory()->create(['name' => 'Other Group', 'is_public' => false]);

        $results = $this->service->search($user, 'User');
        expect(collect($results)->pluck('name'))->toContain('Current User')
            ->and(collect($results)->pluck('name'))->not->toContain('Other User');

        $groupResults = $this->service->search($user, 'Group');
        expect($groupResults)->toBeEmpty();
    });

    it('returns public groups for non-managers when showPublic is true', function () {
        $user = User::factory()->create();
        $publicGroup = Group::factory()->create(['name' => 'Public Group', 'is_public' => true]);

        $results = $this->service->search($user, 'Public', showPublic: true);
        expect(collect($results)->pluck('name'))->toContain('Public Group');
    });

    it('returns groups where user has specific permissions', function () {
        $user = User::factory()->create();
        $group = Group::factory()->create(['name' => 'Permitted Group']);
        $permission = Permission::firstOrCreate(['code' => 'my_permission_group'], [
            'name' => 'My Permission',
            'action' => 'my',
            'model' => 'group',
            'scope' => 'group',
        ]);
        $role = Role::factory()->create(['group_id' => $group->id]);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role, ['group_id' => $group->id]);

        $results = $this->service->search($user, 'Permitted', permissions: ['my_permission_group']);
        expect(collect($results)->pluck('name'))->toContain('Permitted Group');
    });

    it('handles various selectedIds formats and ensures privacy', function () {
        $user = User::factory()->create(['name' => 'Current User']);
        $otherUser = User::factory()->create(['name' => 'Other User']);

        $selectedIds = ["User:{$user->id}", "User:{$otherUser->id}", 'InvalidFormat', 'Group:999'];

        $results = $this->service->search($user, '', selectedIds: $selectedIds);

        $ids = collect($results)->pluck('id')->toArray();
        expect($ids)->toContain("User:{$user->id}")
            ->and($ids)->not->toContain("User:{$otherUser->id}");
    });

    it('searches by email for users and guests', function () {
        $user = User::factory()->create(); // global manager to see everything
        $group = Group::factory()->create();
        $permission = Permission::firstOrCreate(['code' => 'manage_reservation_global'], [
            'name' => 'Manage Reservation',
            'action' => 'manage',
            'model' => 'reservation',
            'scope' => 'global',
        ]);
        $role = Role::factory()->create(['group_id' => $group->id]);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role, ['group_id' => $group->id]);

        $targetUser = User::factory()->create(['email' => 'findme@example.com']);
        $targetGuest = Guest::factory()->create(['email' => 'findguest@example.com']);

        $results = $this->service->search($user, 'findme');
        expect(collect($results)->pluck('email'))->toContain('findme@example.com');

        $results = $this->service->search($user, 'findguest');
        expect(collect($results)->pluck('email'))->toContain('findguest@example.com');
    });

    it('handles selectedIds as a guest and ensures privacy', function () {
        $publicGroup = Group::factory()->create(['name' => 'Public Group', 'is_public' => true]);
        $privateGroup = Group::factory()->create(['name' => 'Private Group', 'is_public' => false]);
        $someUser = User::factory()->create();

        // As a guest, I should only be able to resolve public groups from selectedIds
        $selectedIds = ["Group:{$publicGroup->id}", "Group:{$privateGroup->id}", "User:{$someUser->id}"];

        $results = $this->service->search(null, '', selectedIds: $selectedIds);

        $ids = collect($results)->pluck('id')->toArray();
        expect($ids)->toContain("Group:{$publicGroup->id}")
            ->and($ids)->not->toContain("Group:{$privateGroup->id}")
            ->and($ids)->not->toContain("User:{$someUser->id}");
    });

    it('filters selected group items for non-managers based on permissions and showPublic', function () {
        $user = User::factory()->create();
        $permittedGroup = Group::factory()->create(['name' => 'Permitted', 'is_public' => false]);
        $publicGroup = Group::factory()->create(['name' => 'Public', 'is_public' => true]);
        $privateGroup = Group::factory()->create(['name' => 'Private', 'is_public' => false]);

        $permission = Permission::firstOrCreate(['code' => 'test_permission_group'], [
            'name' => 'Test', 'action' => 'test', 'model' => 'group', 'scope' => 'group',
        ]);
        $role = Role::factory()->create(['group_id' => $permittedGroup->id]);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role, ['group_id' => $permittedGroup->id]);

        $selectedIds = ["Group:{$permittedGroup->id}", "Group:{$publicGroup->id}", "Group:{$privateGroup->id}"];

        // Test with permissions filter
        $results = $this->service->search($user, '', selectedIds: $selectedIds, permissions: ['test_permission_group']);
        $ids = collect($results)->pluck('id')->toArray();
        expect($ids)->toContain("Group:{$permittedGroup->id}")
            ->and($ids)->not->toContain("Group:{$privateGroup->id}");

        // Test with showPublic filter
        $results = $this->service->search($user, '', selectedIds: $selectedIds, showPublic: true);
        $ids = collect($results)->pluck('id')->toArray();
        expect($ids)->toContain("Group:{$publicGroup->id}");
    });

    it('returns correct icons and formats', function () {
        $guest = Guest::factory()->create(['name' => 'Icon Guest']);
        // Need to be manager to see guest
        $user = User::factory()->create();
        $group = Group::factory()->create();
        $permission = Permission::firstOrCreate(['code' => 'manage_reservation_global'], [
            'name' => 'Manage Reservation',
            'action' => 'manage',
            'model' => 'reservation',
            'scope' => 'global',
        ]);
        $role = Role::factory()->create(['group_id' => $group->id]);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role, ['group_id' => $group->id]);

        $results = $this->service->search($user, 'Icon Guest');
        $result = collect($results)->first();

        expect($result['icon'])->toBe('o-user-plus')
            ->and($result['type'])->toBe(__('Guest'));
    });

    it('sorts results correctly: current user first, then groups, other users, and guests', function () {
        $user = User::factory()->create(['name' => 'Current User']);
        $group = Group::factory()->create(['name' => 'A Group']); // Global group for manager
        $permission = Permission::firstOrCreate(['code' => 'manage_reservation_global'], [
            'name' => 'Manage Reservation',
            'action' => 'manage',
            'model' => 'reservation',
            'scope' => 'global',
        ]);
        $role = Role::factory()->create(['group_id' => $group->id]);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role, ['group_id' => $group->id]);

        $otherUser = User::factory()->create(['name' => 'Other User']);
        $otherGroup = Group::factory()->create(['name' => 'Other Group']);
        $guest = Guest::factory()->create(['name' => 'Other Guest']);

        $results = $this->service->search($user, '');

        $ids = collect($results)->pluck('id')->toArray();

        // Current user should be at index 0
        expect($ids[0])->toBe("User:{$user->id}");

        // Find indices
        $indices = [
            'User' => [],
            'Group' => [],
            'Guest' => [],
        ];

        foreach ($ids as $index => $id) {
            [$type, $val] = explode(':', $id);
            if ($id === "User:{$user->id}") continue;
            $indices[$type][] = $index;
        }

        // Groups (priority 2) should be before Other Users (priority 3)
        if (!empty($indices['Group']) && !empty($indices['User'])) {
            expect(min($indices['Group']))->toBeLessThan(min($indices['User']));
        }

        // Other Users (priority 3) should be before Guests (priority 4)
        if (!empty($indices['User']) && !empty($indices['Guest'])) {
            expect(min($indices['User']))->toBeLessThan(min($indices['Guest']));
        }
    });
});
