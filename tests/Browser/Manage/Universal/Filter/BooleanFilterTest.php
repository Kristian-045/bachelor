<?php

use App\Models\User;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Boolean Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_user_global']);
        auth()->login($this->admin);

        $this->user1 = User::factory()->create(['name' => 'jan_']);
    });

    it('integration - boolean filter UI updates table', function () {
        $deactivatedUser = User::factory()->create(['name' => 'deact_', 'deleted_at' => now()]);

        $this->visit(route('user.manage'))
            ->assertSee('jan_')
            ->assertDontSee('deact_')
            ->check("@trashed-filter")
            ->assertSee('deact_')
            ->assertSee('jan_');
    });
});
