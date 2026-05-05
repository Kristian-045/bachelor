<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use App\Models\User;
use App\Queries\GroupUserQuery;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = User::factory()->create();
    actingAs($this->admin);
});

describe('GroupUserQuery - query', function () {
    it('it filters by user_id', function () {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $group = Group::factory()->create();
        $role = Role::factory()->forGroup($group)->create();

        $gu1 = GroupUser::create(['user_id' => $user1->id, 'group_id' => $group->id, 'role_id' => $role->id]);
        $gu2 = GroupUser::create(['user_id' => $user2->id, 'group_id' => $group->id, 'role_id' => $role->id]);

        $queryHelper = new GroupUserQuery;

        $results = $queryHelper->query(['filter' => ['user_id' => $user1->id]])->get();
        expect($results->pluck('id'))->toContain($gu1->id)->not->toContain($gu2->id);
    });

    it('filters by group_id', function () {
        $user = User::factory()->create();
        $group1 = Group::factory()->create();
        $group2 = Group::factory()->create();
        $role1 = Role::factory()->forGroup($group1)->create();
        $role2 = Role::factory()->forGroup($group2)->create();

        $gu1 = GroupUser::create(['user_id' => $user->id, 'group_id' => $group1->id, 'role_id' => $role1->id]);
        $gu2 = GroupUser::create(['user_id' => $user->id, 'group_id' => $group2->id, 'role_id' => $role2->id]);

        $queryHelper = new GroupUserQuery;

        $results = $queryHelper->query(['filter' => ['group_id' => $group1->id]])->get();
        expect($results->pluck('id'))->toContain($gu1->id)->not->toContain($gu2->id);
    });
});
