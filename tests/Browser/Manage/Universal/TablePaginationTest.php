<?php

use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Table Pagination', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->user1 = User::factory()->create(['name' => 'jan_']);
        $this->user2 = User::factory()->create(['name' => 'ema_']);
        $this->field = SportField::factory()->create(['name' => 'Main Field']);

        Carbon::setTestNow(Carbon::parse('2026-04-20 10:00:00'));
    });

    it('integration - can navigate through pagination in a management table', function () {
        // Create 12 reservations (page 1) - reservation-table perPage defaults to 12 in manage.blade.php
        // One is for user1
        Reservation::factory()->forUser($this->user1)->create([
            'sport_field_id' => $this->field->id,
            'start_time' => Carbon::now()->addDays(1),
        ]);
        
        // 11 others
        Reservation::factory()->count(11)->create([
            'sport_field_id' => $this->field->id,
            'start_time' => Carbon::now()->addDays(1),
        ]);

        // Create 13th reservation (should be on page 2 because it's older and we sort desc)
        Reservation::factory()->forUser($this->user2)->create([
            'sport_field_id' => $this->field->id,
            'start_time' => Carbon::now()->subDays(10),
        ]);

        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->assertDontSee('ema_')
            ->click('[dusk="nextPage.reservation-page.after"]')
            ->assertDontSee('jan_')
            ->assertSee('ema_');
    });
});
