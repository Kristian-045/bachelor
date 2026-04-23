<?php

use App\Models\Reservation;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Select Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);
    });

    it('integration - select filter UI updates URL', function () {
        Reservation::factory()->create(['verified_at' => now()]); 

        $this->visit(route('reservation.manage'))
            ->select('verified', 'no')
            ->assertQueryStringHas('verified', 'no');
    });
});
