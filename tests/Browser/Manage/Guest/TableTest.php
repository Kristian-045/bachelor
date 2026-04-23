<?php

use App\Models\Guest;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\assertSoftDeleted;

describe('Browser test - Guest Management Table', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_guest_global']);
        auth()->login($this->admin);

        $this->guest = Guest::factory()->create(['name' => 'jan_guest_']);
    });

    it('can view a guest from row actions', function () {
        $this->visit(route('guest.manage'))
            ->assertSee('jan_guest_')
            ->click("@guest-actions-button-{$this->guest->id}")
            ->assertSee(__('View'))
            ->click("@view-guest-button-{$this->guest->id}")
            ->assertPathIs(route('guest.view', $this->guest->id, absolute: false));
    });

    it('can deactivate a guest from row actions', function () {
        $this->visit(route('guest.manage'))
            ->assertSee('jan_guest_')
            ->click("@guest-actions-button-{$this->guest->id}")
            ->assertSee(__('Deactivate'))
            ->click("@deactivate-guest-button-{$this->guest->id}")
            ->assertSee(__('Deactivate guest'))
            ->click("@confirm-deactivate-guest-{$this->guest->id}")
            ->assertSee(__('toast.guest_deleted_successfully'));

        assertSoftDeleted($this->guest);
    });

    it('can restore a deactivated guest from row actions', function () {
        $deactivatedGuest = Guest::factory()->create(['name' => 'ema_guest_', 'deleted_at' => now()]);

        $this->visit(route('guest.manage', ['trashed' => 'only']))
            ->assertSee('ema_guest_')
            ->click("@guest-actions-button-{$deactivatedGuest->id}")
            ->assertSee(__('Restore'))
            ->click("@restore-guest-button-{$deactivatedGuest->id}")
            ->assertSee(__('toast.guest_restored_successfully'));

        expect($deactivatedGuest->fresh()->trashed())->toBeFalse();
    });

    it('can bulk deactivate guests', function () {
        $guest2 = Guest::factory()->create(['name' => 'bob_guest_']);

        $this->visit(route('guest.manage'))
            ->assertSee('jan_guest_')
            ->assertSee('bob_guest_')
            ->check("input[value='{$this->guest->id}']")
            ->check("input[value='{$guest2->id}']")
            ->assertSee(__('Selected guests'))
            ->click('[data-test="bulk-action-bar"] button.btn-error')
            ->assertSee(__('Deactivate guests'))
            ->click('@confirm-bulk-action-btn')
            ->assertSee(__('Success'));

        assertSoftDeleted($this->guest);
        assertSoftDeleted($guest2);
    });
});
