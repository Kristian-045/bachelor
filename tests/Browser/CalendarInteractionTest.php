<?php

use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Calendar Interaction', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->sportField = SportField::factory()->create(['name' => 'Main Field']);

        // Set a fixed date (Monday)
        Carbon::setTestNow(Carbon::parse('2026-04-20 09:00:00'));
        $this->date = '2026-04-20';

        $this->reservation = Reservation::factory()
            ->forUser($this->admin)
            ->forSportFields([$this->sportField->id])
            ->create([
                'start_time' => $this->date . ' 14:00:00',
                'end_time' => $this->date . ' 15:00:00',
            ]);
    });

    it('can open reservation popup and redirect to edit', function () {
        $this->visit(route('reservation.my-reservation'))
            ->assertSee('Main Field')
            ->click("@reservation-slot-{$this->reservation->id}")
            ->assertSee(__('Edit'))
            ->click('@edit-slot-btn')
            ->assertPathIs(route('reservation.edit', ['reservation' => $this->reservation], absolute: false));
    });

    it('can open reservation popup and delete reservation', function () {
        $this->visit(route('reservation.my-reservation'))
            ->assertSee('Main Field')
            ->click("@reservation-slot-{$this->reservation->id}")
            ->assertSee(__('Delete'))
            ->click('@delete-slot-btn')
            ->assertSee(__('toast.reservation_deleted_successfully'));

        assertDatabaseMissing('reservations', [
            'id' => $this->reservation->id,
        ]);
    });

    it('can drag on calendar to create reservation', function () {
        $this->reservation->delete();

        $browser = $this->visit(route('reservation.my-reservation'))
            ->assertSee(__('My reservations'));

        $browser->script("
                const el = document.querySelector('[x-ref=\"dragContainer\"]');
                const rect = el.getBoundingClientRect();
                const startY = rect.top + 240;//from 10:00
                const endY = rect.top + 280;  //to   11:00

                // Simulate start drag
                el.dispatchEvent(new MouseEvent('mousedown', {
                    clientX: rect.left + 50,
                    clientY: startY,
                    bubbles: true
                }));

                // Simulate move
                el.dispatchEvent(new MouseEvent('mousemove', {
                    clientX: rect.left + 50,
                    clientY: endY,
                    bubbles: true
                }));

                // Simulate end drag
                el.dispatchEvent(new MouseEvent('mouseup', {
                    bubbles: true
                }));
            ");

        $browser->assertSee(__('Create reservation'))
            ->assertVisible('#create_reservation_modal')
            ->click(__('Create'))
            ->assertSee('Main Field');
    });
});
