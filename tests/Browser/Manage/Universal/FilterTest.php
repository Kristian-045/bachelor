<?php

use App\Models\User;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Management Filters', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->user1 = User::factory()->create(['name' => 'jan', 'email' => 'jan@gmail.com']);
        $this->user2 = User::factory()->create(['name' => 'Ema', 'email' => 'ema@gmail.com']);
    });

    it('can search for a reserver in the management filter', function () {
        $this->visit(route('reservation.manage'))
            ->click('@reserver-filter')
            ->typeSlowly('[data-test="reserver-filter"] input[x-ref="searchInput"]', 'Ema')
            ->assertSee('ema@gmail.com')
            ->assertDontSee('jan@gmail.com');
    });
});
