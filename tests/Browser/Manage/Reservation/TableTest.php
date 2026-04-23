<?php

use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Reservation Management Table', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->user = User::factory()->create(['name' => 'jan_']);
        $this->field = SportField::factory()->create(['name' => 'Main Field']);

        Carbon::setTestNow(Carbon::parse('2026-04-20 10:00:00'));
        $date = '2026-04-20';

        $this->res1 = Reservation::factory()->forUser($this->user)->create([
            'sport_field_id' => $this->field->id,
            'start_time' => $date . ' 10:00:00',
            'end_time' => $date . ' 11:00:00',
        ]);

        $this->res2 = Reservation::factory()->forUser($this->admin)->create([
            'sport_field_id' => $this->field->id,
            'start_time' => $date . ' 12:00:00',
            'end_time' => $date . ' 13:00:00',
        ]);
    });

    it('redirects to view on row click', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->click('text=10:00')
            ->assertPathIs(route('reservation.view', ['reservation' => $this->res1], absolute: false));
    });

    it('can view a reservation from row actions', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->click("@row-actions-{$this->res1->id}")
            ->assertSee(__('View'))
            ->click("@view-row-btn-{$this->res1->id}")
            ->assertPathIs(route('reservation.view', ['reservation' => $this->res1], absolute: false));
    });

    it('can edit a reservation from row actions', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->click("@row-actions-{$this->res1->id}")
            ->assertSee(__('Edit'))
            ->click("@edit-row-btn-{$this->res1->id}")
            ->assertPathIs(route('reservation.edit', ['reservation' => $this->res1], absolute: false));
    });

    it('can delete a reservation from row actions', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->click("@row-actions-{$this->res1->id}")
            ->assertSee(__('Delete'))
            ->click("@delete-row-btn-{$this->res1->id}")
            ->assertSee(__('Delete reservation'))
            ->click("@confirm-delete-row-btn-{$this->res1->id}")
            ->assertSee(__('toast.reservation_deleted_successfully'));

        assertDatabaseMissing('reservations', ['id' => $this->res1->id]);
    });

    it('can bulk delete reservations', function () {
        $this->visit(route('reservation.manage'))
            ->assertSee('jan_')
            ->check("input[value='{$this->res1->id}']")
            ->check("input[value='{$this->res2->id}']")
            ->assertSee(__('Selected reservations'))
            ->click('[data-test="bulk-action-bar"] button.btn-error')
            ->assertSee(__('Selected reservations'))
            ->click('@confirm-bulk-action-btn')
            ->assertSee(__('Success'));

        assertDatabaseMissing('reservations', ['id' => $this->res1->id]);
        assertDatabaseMissing('reservations', ['id' => $this->res2->id]);
    });
});
