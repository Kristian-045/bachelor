<?php

use App\Data\ReservationType;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;

describe('Browser test - Reservation Management Filters', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->user = User::factory()->create(['name' => 'jan_', 'email' => 'jan_@gmail.com']);
        $this->field1 = SportField::factory()->create(['name' => 'Pool']);
        $this->field2 = SportField::factory()->create(['name' => 'Field']);

        Carbon::setTestNow(Carbon::parse('2026-04-20 10:00:00'));
        $date = '2026-04-20';

        // 1. User reservation, Field 1, Normal, Verified
        $this->res1 = Reservation::factory()->forUser($this->user)->create([
            'sport_field_id' => $this->field1->id,
            'type' => ReservationType::Normal,
            'verified_at' => now(),
            'start_time' => $date . ' 10:00:00',
            'end_time' => $date . ' 11:00:00',
        ]);

        // 2. Admin reservation, Field 2, Capacity, Unverified
        $this->res2 = Reservation::factory()->forUser($this->admin)->create([
            'sport_field_id' => $this->field2->id,
            'type' => ReservationType::Capacity,
            'verified_at' => null,
            'start_time' => $date . ' 12:00:00',
            'end_time' => $date . ' 13:00:00',
        ]);
    });

    it('can filter by reserver', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->assertSee($this->admin->name)
            ->click('@reserver-filter')
            ->assertSee('jan_@gmail.com')
            ->click('jan_')
            //this is so dropdown from reserver filter will disappear
            ->click(__('Manage reservations'))
            ->assertQueryStringHas('reservers', 'User:' . $this->user->id)
            ->assertDontSee($this->admin->name);
    });

    it('can filter by sport field', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('Pool')
            ->click('@sport-field-filter')
            ->click('Pool')
            ->click(__('Manage reservations'))
            ->assertQueryStringHas('sport_fields', (string)$this->field1->id)
            ->assertSee('jan_')
            ->assertDontSee($this->admin->name);
    });

    it('can filter by reservation type', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->click('@type-filter')
            ->click(__('reservation_Capacity'))
            ->click(__('Manage reservations'))
            ->assertSee($this->admin->name)
            ->assertDontSee('jan_');
    });

    it('can filter by verification status', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->click('@verified-filter')
            ->click(__('No'))
            ->assertSee($this->admin->name) // res2 is unverified
            ->assertDontSee('jan_'); // res1 is verified
    });

    it('can filter by date range', function () {
        $this->user2 = User::factory()->create(['name' => 'ema_']);
        Reservation::factory()->forUser($this->user2)->create([
            'sport_field_id' => $this->field2->id,
            'type' => ReservationType::Capacity,
            'verified_at' => null,
            'start_time' => '2026-04-21 12:00:00',
            'end_time' => '2026-04-21 13:00:00',
        ]);

        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->assertSee('ema_')
            ->fill('date_from', '2026-04-21')
            ->fill('date_to', '2026-04-21')
            ->assertDontSee('jan_')
            ->assertSee('ema_');
    });
});
