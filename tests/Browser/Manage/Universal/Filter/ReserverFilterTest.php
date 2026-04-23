<?php

use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Reserver Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->user1 = User::factory()->create(['name' => 'jan_']);
        $this->user2 = User::factory()->create(['name' => 'ema_']);
    });

    it('integration - reserver filter UI updates table', function () {
        Reservation::factory()->forUser($this->user1)->create();
        Reservation::factory()->forUser($this->user2)->create();

        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->assertSee('ema_')
            ->click('@reserver-filter')
            ->typeSlowly('[data-test="reserver-filter"] input[x-ref="searchInput"]', 'ema_')
            ->wait(0.3)
            ->click($this->user2->name)
            ->click(__('Reservation management')) // close dropdown
            ->assertSee('ema_')
            ->assertDontSee('jan_');
    });
});
