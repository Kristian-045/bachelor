<?php

use App\Data\ReservationType;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Management Filters', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->user1 = User::factory()->create(['name' => 'jan_', 'email' => 'jan_@gmail.com']);
        $this->user2 = User::factory()->create(['name' => 'ema_', 'email' => 'ema_@gmail.com']);
    });

    it('can search for a reserver in the management filter', function () {
        $this->visit(route('reservation.manage'))
            ->click('@reserver-filter')
            ->typeSlowly('[data-test="reserver-filter"] input[x-ref="searchInput"]', 'ema_')
            ->assertSee('ema_@gmail.com')
            ->assertDontSee('jan_@gmail.com');
    });

    it('can clear filters', function () {
        Reservation::factory()
            ->forUser($this->admin)
            ->type(ReservationType::Capacity)
            ->create();

        Reservation::factory()
            ->forUser($this->user1)
            ->create();

        // Start with pre-filled filter in URL
        $this->visit(route('reservation.manage', ['type' => ReservationType::Capacity->value]))
            ->assertDontSee('jan_')
            ->assertSee($this->admin->name)
            ->click('@clear-filters-button')
            ->assertQueryStringMissing('type')
            ->assertSee('jan_')
            ->assertSee($this->admin->name);
    });
});
