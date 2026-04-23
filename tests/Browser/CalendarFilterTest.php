<?php

use App\Models\Group;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\GroupUserService;
use App\Services\RoleService;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;

describe('Browser test - Calendar Filters', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global', 'manage_group_user_global']);
        auth()->login($this->admin);

        $this->group1 = Group::factory()->create(['name' => 'Football']);
        $this->group2 = Group::factory()->create(['name' => 'Basketball']);

        app(RoleService::class)->createDefaultRolesForGroup($this->group1);
        app(RoleService::class)->createDefaultRolesForGroup($this->group2);

        app(GroupUserService::class)->attachUsers($this->group1, [$this->admin->id]);
        app(GroupUserService::class)->attachUsers($this->group2, [$this->admin->id]);

        $this->sportField1 = SportField::factory()->create(['name' => 'Pool']);
        $this->sportField2 = SportField::factory()->create(['name' => 'Field']);

        // Set a fixed date
        Carbon::setTestNow(Carbon::parse('2026-04-20 10:00:00'));
        $date = '2026-04-20';

        $this->reservation1 = Reservation::factory()
            ->forGroup($this->group1)
            ->forSportFields([$this->sportField1->id])
            ->create([
                'start_time' => $date . ' 10:00:00',
                'end_time' => $date . ' 11:00:00',
            ]);

        $this->reservation2 = Reservation::factory()
            ->forGroup($this->group2)
            ->forSportFields([$this->sportField2->id])
            ->create([
                'start_time' => $date . ' 12:00:00',
                'end_time' => $date . ' 13:00:00',
            ]);

        $this->reservationAdmin = Reservation::factory()
            ->forUser($this->admin)
            ->forGroup($this->group1)
            ->create([
                'start_time' => $date . ' 14:00:00',
                'end_time' => $date . ' 15:00:00',
            ]);
    });

    it('can search and filter by reserver', function () {
        $this->visit(route('reservation.my-reservation'))
            ->click('@reserver-filter')
            ->click('Football')
            ->assertQueryStringHas('reservers', 'Group:' . $this->group1->id)
            //so filter is unfocused and dropdown will disappear
            ->click(__('Select week to show'))
            ->assertSee('Pool')
            ->assertDontSee('Basketball');
    });

    it('can filter by sport field', function () {
        $this->visit(route('reservation.my-reservation'))
            ->assertSee('Pool')
            ->click('@sport-field-filter')
            ->click('[data-test="sport-field-filter"] [wire\:key="option-' . $this->sportField1->id . '"]')
            ->assertQueryStringHas('sport_fields', (string)$this->sportField1->id)
            ->click(__('Select week to show'))
            ->assertSee('Pool')
            ->assertDontSee('Basketball');

    });
    it('can clear all filters', function () {
        // Start with pre-filled filter in URL
        $this->visit(route('reservation.my-reservation', ['sport_fields' => $this->sportField1->id]))
            ->assertSee('Pool')
            ->assertDontSee('Basketball')
            ->click('@clear-filters-button')
            ->assertSee('Basketball')
            ->assertPathIs(route('reservation.my-reservation', absolute: false))
            ->assertQueryStringMissing('sport_fields')
            ->assertSee('Pool')
            ->assertSee('Field');
    });

    it('persists filters on reload', function () {
        $this->visit(route('reservation.my-reservation', ['sport_fields' => $this->sportField1->id]))
            ->assertSee('Pool')
            ->assertDontSee('Basketball')
            ->refresh()
            ->assertSee('Pool')
            ->assertQueryStringHas('sport_fields', (string)$this->sportField1->id)
            ->assertDontSee('Basketball');
    });
});
