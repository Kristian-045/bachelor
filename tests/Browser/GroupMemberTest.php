<?php

use App\Models\User;
use App\Models\Group;
use App\Services\GroupUserService;
use App\Services\RoleService;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Group Member Management', function () {

    beforeEach(function () {
        $this->admin = $this->userWithPermissions('manage_group_user_global');
        $this->group = Group::factory()->create();
        app(RoleService::class)->createDefaultRolesForGroup($this->group);

        $adminRole = $this->group->roles->where('name', __('Administrator'))->first();
        $this->group->users()->attach($this->admin, ['role_id' => $adminRole->id]);

        $this->user1 = User::factory()->withoutTwoFactor()->create(['name' => 'jan_', 'email' => 'jan_@gmail.com']);
        $this->user2 = User::factory()->withoutTwoFactor()->create(['name' => 'ema_', 'email' => 'ema_@gmail.com']);
    });

    it('can search users', function () {
        auth()->login($this->admin);

        $page = $this->visit(route('group.view', $this->group))
            ->click(__('Manage users'))
            ->assertSee(__('Users in group'));

        // Add first user
        $page->click('@add-user-choices')
            //this click works
            ->typeSlowly('[data-test="add-user-choices"] input[x-ref="searchInput"]', $this->user1->name)
            ->wait(0.5)
            ->assertDontSee($this->user2->email)
            ->assertSee($this->user1->email);
    });

    it('can add multiple members to a group', function () {
        auth()->login($this->admin);

        $page = $this->visit(route('group.view', $this->group))
            ->click(__('Manage users'))
            ->assertSee(__('Users in group'));

        // Add first user
        $page->click('@add-user-choices')
            ->click('text=' . $this->user1->email)
            ->click('text=' . $this->user2->email)
            ->click('@append-user-button')
            ->assertSee(__('toast.users_added_to_group'));

        assertDatabaseHas('group_user', [
            'group_id' => $this->group->id,
            'user_id' => $this->user1->id,
        ]);

        assertDatabaseHas('group_user', [
            'group_id' => $this->group->id,
            'user_id' => $this->user2->id,
        ]);
    });


    it('can delete user', function () {
        auth()->login($this->admin);

        app(GroupUserService::class)->attachUsers($this->group, [$this->user1->id, $this->user2->id]);

        $this->visit(route('group.view', $this->group))
            ->click(__('Manage users'))
            ->assertSee(__('Users in group'))
            ->click("@remove-user-button-{$this->user1->id}")
            ->click("@confirm-remove-user-{$this->user1->id}")
            ->assertSee(__('toast.user_removed_from_group'));

        assertDatabaseMissing('group_user', [
            'group_id' => $this->group->id,
            'user_id' => $this->user1->id,
        ]);

    });

    it('can change user role', function () {
        auth()->login($this->admin);

        app(GroupUserService::class)->attachUsers($this->group, [$this->user1->id, $this->user2->id]);

        $this->visit(route('group.view', $this->group))
            ->click(__('Manage users'))
            ->assertSee(__('Users in group'))
            ->click("@edit-role-select-{$this->user1->id}")
            ->select("@edit-role-select-{$this->user1->id}",__('Administrator'))
            ->assertSee(__('toast.role_updated'));

        assertDatabaseHas('group_user', [
            'group_id' => $this->group->id,
            'user_id' => $this->user1->id,
            'role_id' => $this->group->roles->where('name', __('Administrator'))->first()->id,

        ]);

    });

});
