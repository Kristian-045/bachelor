<?php

use App\Models\Reservation;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Date Range Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        Carbon::setTestNow(Carbon::parse('2026-04-20 10:00:00'));
    });

    it('integration - date range filter UI updates table', function () {
        Reservation::factory()->create(['start_time' => '2026-04-20 10:00:00']);
        Reservation::factory()->create(['start_time' => '2026-04-25 10:00:00']);

        $this->visit(route('reservation.manage'))
            ->fill('date_from', '2026-04-24')
            ->fill('date_to', '2026-04-26')
            ->wait(0.5)
            ->assertSee('25.04.2026')
            ->assertDontSee('20.04.2026');
    });
});
