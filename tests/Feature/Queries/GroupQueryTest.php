<?php

use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use App\Queries\GroupQuery;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = $this->userWithPermissions(['view_hidden_group_global']);
    actingAs($this->admin);
});

describe('GroupQuery - query', function () {
    it('it filters by name', function () {
        $group1 = Group::factory()->create(['name' => 'Alpha Group']);
        $group2 = Group::factory()->create(['name' => 'Beta Group']);

        $queryHelper = new GroupQuery;

        $results = $queryHelper->query(['filter' => ['name' => 'Alpha']])->get();
        expect($results->pluck('id'))->toContain($group1->id)->not->toContain($group2->id);
    });

    it('filters by user', function () {
        $user = User::factory()->create();
        $group1 = Group::factory()->create();
        $group2 = Group::factory()->create();

        $role = Role::factory()->forGroup($group1)->create();
        $group1->users()->attach($user, ['role_id' => $role->id]);

        $queryHelper = new GroupQuery;

        $results = $queryHelper->query(['filter' => ['user' => $user->id]])->get();
        expect($results->pluck('id'))->toContain($group1->id)->not->toContain($group2->id);
    });

    it('it filters by trashed status', function () {
        $activeGroup = Group::factory()->create(['is_public' => true]);
        $deactivatedGroup = Group::factory()->create(['is_public' => true, 'deleted_at' => now()]);

        $queryHelper = new GroupQuery;

        // Default (only active)
        $results = $queryHelper->query([])->get();
        expect($results->pluck('id'))->toContain($activeGroup->id)->not->toContain($deactivatedGroup->id);

        // With trashed
        $results = $queryHelper->query(['filter' => ['trashed' => 'with']])->get();
        expect($results->pluck('id'))->toContain($activeGroup->id, $deactivatedGroup->id);
    });

    it('it filters by created at date range', function () {
        $group1 = Group::factory()->create(['created_at' => '2026-01-01 10:00:00', 'is_public' => true]);
        $group2 = Group::factory()->create(['created_at' => '2026-01-15 10:00:00', 'is_public' => true]);
        $group3 = Group::factory()->create(['created_at' => '2026-01-30 10:00:00', 'is_public' => true]);

        $queryHelper = new GroupQuery;

        $results = $queryHelper->query(['filter' => [
            'created_at_from' => '2026-01-10',
            'created_at_to' => '2026-01-20',
        ]])->get();

        expect($results->pluck('id'))->toContain($group2->id)->not->toContain($group1->id ?? 0, $group3->id ?? 0);
    });

    it('it sorts groups', function () {
        $groupA = Group::factory()->create(['name' => 'Sort Alpha', 'is_public' => true, 'created_at' => now()->subDay()]);
        $groupB = Group::factory()->create(['name' => 'Sort Beta', 'is_public' => true, 'created_at' => now()]);

        $queryHelper = new GroupQuery;

        // Sort by name asc
        $results = $queryHelper->query(['sort' => 'name'])->get();
        $sortedNames = $results->pluck('name')->filter(fn ($name) => str_starts_with($name, 'Sort'))->values();
        expect($sortedNames[0])->toBe('Sort Alpha')
            ->and($sortedNames[1])->toBe('Sort Beta');

        // Sort by name desc
        $results = $queryHelper->query(['sort' => '-name'])->get();
        $sortedNames = $results->pluck('name')->filter(fn ($name) => str_starts_with($name, 'Sort'))->values();
        expect($sortedNames[0])->toBe('Sort Beta')
            ->and($sortedNames[1])->toBe('Sort Alpha');

        // Sort by users_count
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $roleA = Role::factory()->forGroup($groupA)->create();
        $roleB = Role::factory()->forGroup($groupB)->create();

        $groupA->users()->attach($user1, ['role_id' => $roleA->id]);
        $groupA->users()->attach($user2, ['role_id' => $roleA->id]); // 2 users

        $groupB->users()->attach($user1, ['role_id' => $roleB->id]); // 1 user

        $results = $queryHelper->query(['sort' => 'users_count'])->get();
        // Re-filter results to only our sorted groups
        $sortedIds = $results->pluck('id')->intersect([$groupA->id, $groupB->id])->values();
        expect($sortedIds[0])->toBe($groupB->id) // 1 user
            ->and($sortedIds[1])->toBe($groupA->id); // 2 users
    });
});
