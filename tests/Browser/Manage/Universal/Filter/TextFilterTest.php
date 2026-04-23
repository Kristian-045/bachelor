<?php

use App\Models\User;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Text Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_user_global']);
        auth()->login($this->admin);

        $this->user1 = User::factory()->create(['name' => 'jan_']);
        $this->user2 = User::factory()->create(['name' => 'ema_']);
    });

    it('integration - text filter UI updates table', function () {
        $this->visit(route('user.manage'))
            ->assertSee('jan_')
            ->assertSee('ema_')
            ->type('input[name="name"]', 'jan_')
            ->assertSee('jan_')
            ->assertDontSee('ema_');
    });
});
