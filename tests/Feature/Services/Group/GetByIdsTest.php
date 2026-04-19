<?php

use App\Models\Group;
use App\Models\User;
use App\Models\Role;
use App\Services\GroupService;

beforeEach(function () {
    $this->service = app(GroupService::class);
});

describe('GroupService - getGroupsByIds', function () {
    it('returns empty collection when no ids provided', function () {
        $result = $this->service->getGroupsByIds([]);
        expect($result)->toBeEmpty();
    });

    it('returns empty collection when ids are filtered out', function () {
        $result = $this->service->getGroupsByIds([0, null, false]);
        expect($result)->toBeEmpty();
    });

    it('returns groups by ids in sorted order', function () {
        $group1 = Group::factory()->create();
        $group2 = Group::factory()->create();
        
        $ids = [$group2->id, $group1->id];
        $result = $this->service->getGroupsByIds($ids);
        
        expect($result)->toHaveCount(2)
            ->and($result->pluck('id')->toArray())->toBe([min($ids), max($ids)]);
    });
});

describe('GroupService - getGroupsForUser', function () {
    it('returns groups for a specific user', function () {
        $user = User::factory()->create();
        $group = Group::factory()->create();
        $user->groups()->attach($group, ['role_id' => Role::factory()->create()->id]);

        $result = $this->service->getGroupsForUser($user);

        expect($result)->toHaveCount(1)
            ->and($result->first()->id)->toBe($group->id);
    });
});
