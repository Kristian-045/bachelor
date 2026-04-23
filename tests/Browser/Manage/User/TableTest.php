<?php

use App\Models\User;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertSoftDeleted;

describe('Browser test - User Management Table', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_user_global']);
        auth()->login($this->admin);

        $this->user = User::factory()->create(['name' => 'jan_']);
    });

    it('can view a user from row actions', function () {
        $this->visit(route('user.manage'))
            ->assertSee('jan_')
            ->click("@user-actions-button-{$this->user->id}")
            ->assertSee(__('View'))
            ->click("@view-user-button-{$this->user->id}")
            ->assertPathIs(route('user.view', $this->user->id, absolute: false));
    });

    it('can deactivate a user from row actions', function () {
        $this->visit(route('user.manage'))
            ->assertSee('jan_')
            ->click("@user-actions-button-{$this->user->id}")
            ->assertSee(__('Deactivate'))
            ->click("@deactivate-user-button-{$this->user->id}")
            ->assertSee(__('Deactivate user'))
            ->click("@confirm-deactivate-user-{$this->user->id}")
            ->assertSee(__('toast.user_deleted_successfully'));

        assertSoftDeleted($this->user);
    });

    it('can restore a deactivated user from row actions', function () {
        $deactivatedUser = User::factory()->create(['name' => 'ema_', 'deleted_at' => now()]);

        $this->visit(route('user.manage', ['trashed' => 'only']))
            ->assertSee('ema_')
            ->click("@user-actions-button-{$deactivatedUser->id}")
            ->assertSee(__('Restore'))
            ->click("@restore-user-button-{$deactivatedUser->id}")
            ->assertSee(__('toast.user_restored_successfully'));

        expect($deactivatedUser->fresh()->trashed())->toBeFalse();
    });

    it('can bulk deactivate users', function () {
        $user2 = User::factory()->create(['name' => 'bob_']);

        $this->visit(route('user.manage'))
            ->assertSee('jan_')
            ->assertSee('bob_')
            ->check("input[value='{$this->user->id}']")
            ->check("input[value='{$user2->id}']")
            ->assertSee(__('Selected users'))
            ->click('[data-test="bulk-action-bar"] button.btn-error')
            ->assertSee(__('Deactivate users'))
            ->click('@confirm-bulk-action-btn')
            ->assertSee(__('Success'));

        assertSoftDeleted($this->user);
        assertSoftDeleted($user2);
    });

    it('can bulk restore users', function () {
        $user1 = User::factory()->create(['name' => 'deact1_', 'deleted_at' => now()]);
        $user2 = User::factory()->create(['name' => 'deact2_', 'deleted_at' => now()]);

        $this->visit(route('user.manage', ['trashed' => 'only']))
            ->assertSee('deact1_')
            ->assertSee('deact2_')
            ->check("input[value='{$user1->id}']")
            ->check("input[value='{$user2->id}']")
            ->assertSee(__('Selected users'))
            ->click('@bulk-restore-button')
            ->assertSee(__('Restore users'))
            ->click('@confirm-bulk-restore-btn')
            ->assertSee(__('Success'));

        expect($user1->fresh()->trashed())->toBeFalse()
            ->and($user2->fresh()->trashed())->toBeFalse();
    });
});
