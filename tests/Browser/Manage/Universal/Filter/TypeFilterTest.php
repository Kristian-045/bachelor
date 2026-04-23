<?php

use App\Data\ReservationType;
use App\Models\Reservation;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Type Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);
    });

    it('integration - type filter UI updates table', function () {
        Reservation::factory()->create(['type' => ReservationType::Normal]);
        Reservation::factory()->create(['type' => ReservationType::Capacity]);

        $this->visit(route('reservation.manage'))
            ->assertSee(__('reservation_Normal'))
            ->assertSee(__('reservation_Capacity'))
            ->click('@type-filter')
            ->click(__('reservation_Capacity'))
            ->click(__('Reservation management'))
            ->assertSee(__('reservation_Capacity'))
            ->assertDontSee(__('reservation_Normal'));
    });
});
