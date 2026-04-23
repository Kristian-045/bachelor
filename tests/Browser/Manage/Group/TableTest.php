<?php

use App\Models\Group;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertSoftDeleted;

describe('Browser test - Group Management Table', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions([
            'view_hidden_group_global',
            'update_group_global',
            'delete_group_global',
            'restore_group_global'
        ]);
        auth()->login($this->admin);

        $this->group = Group::factory()->create(['name' => 'jan_group_']);
    });

    it('can view a group from row actions', function () {
        $this->visit(route('group.manage'))
            ->assertSee('jan_group_')
            ->click("@group-actions-button-{$this->group->id}")
            ->assertSee(__('View'))
            ->click("@view-group-button-{$this->group->id}")
            ->assertPathIs(route('group.view', $this->group->id, absolute: false));
    })->skip(fn() => str_contains(getenv('XDEBUG_MODE') ?? '', 'coverage'), 'Skipped during coverage due to timing flakiness');;

    it('can edit a group from row actions', function () {
        $this->visit(route('group.manage'))
            ->assertSee('jan_group_')
            ->click("@group-actions-button-{$this->group->id}")
            ->assertSee(__('Edit'))
            ->click("@edit-group-button-{$this->group->id}")
            ->assertPathIs(route('group.edit', $this->group->id, absolute: false));
    });

    it('can deactivate a group from row actions', function () {
        $this->visit(route('group.manage'))
            ->assertSee('jan_group_')
            ->click("@group-actions-button-{$this->group->id}")
            ->assertSee(__('Deactivate'))
            ->click("@deactivate-group-button-{$this->group->id}")
            ->assertSee(__('Deactivate group'))
            ->click("@confirm-deactivate-group-{$this->group->id}")
            ->assertSee(__('toast.group_deleted_successfully'));

        assertSoftDeleted($this->group);
    });

    it('can restore a deactivated group from row actions', function () {
        $deactivatedGroup = Group::factory()->create(['name' => 'ema_group_', 'deleted_at' => now()]);

        $this->visit(route('group.manage', ['trashed' => 'only']))
            ->assertSee('ema_group_')
            ->click("@group-actions-button-{$deactivatedGroup->id}")
            ->assertSee(__('Restore'))
            ->click("@restore-group-button-{$deactivatedGroup->id}")
            ->assertSee(__('toast.group_restored_successfully'));

        expect($deactivatedGroup->fresh()->trashed())->toBeFalse();
    });

    it('can bulk deactivate groups', function () {
        $group2 = Group::factory()->create(['name' => 'bob_group_']);

        $this->visit(route('group.manage'))
            ->assertSee('jan_group_')
            ->assertSee('bob_group_')
            ->check("input[value='{$this->group->id}']")
            ->check("input[value='{$group2->id}']")
            ->assertSee(__('Selected groups'))
            ->click('[data-test="bulk-action-bar"] button.btn-error')
            ->assertSee(__('Deactivate groups'))
            ->click('@confirm-bulk-action-btn')
            ->assertSee(__('Success'));

        assertSoftDeleted($this->group);
        assertSoftDeleted($group2);
    });
});
