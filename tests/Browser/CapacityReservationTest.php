<?php

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Capacity Reservation', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        // Fix time to a Monday to ensure "tomorrow" is always in the same week for the calendar view
        Carbon::setTestNow(Carbon::parse('2026-04-20 10:00:00'));
    });

    afterEach(function () {
        Carbon::setTestNow();
    });

    it('can create a capacity reservation', function () {
        $user = $this->userWithPermissions([
            'manage_reservation_group',
            'manage_capacity_reservation_group',
        ]);
        $group = $user->groups->first();
        $sportField = SportField::factory()->create();

        auth()->login($user);

        // We create it for 2 days from "now" (which is Monday), so Wednesday
        $date = now()->addDays(2)->format('Y-m-d');

        $this->visit(route('reservation.create'))
            ->select('@reservation_data-sport_field_id', (string)$sportField->id)
            ->click('@reserver-search')
            ->click($group->name)
            ->fill('@reservation_data-date', $date)
            ->select('@reservation_data-start_time', '10:00')
            ->select('@reservation_data-end_time', '11:00')
            ->select('@reservation_data-type', ReservationType::Capacity->value)
            ->fill('@reservation_data-type_data-title', 'Group Training')
            ->fill('@reservation_data-type_data-cost', '150.50')
            ->fill('@reservation_data-type_data-max_people', '10')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.reservation_created_successfully'));

        assertDatabaseHas('reservations', [
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
            'type' => ReservationType::Capacity->value,
            'sport_field_id' => $sportField->id,
        ]);

        $reservation = Reservation::where('type', ReservationType::Capacity->value)->first();

        assertDatabaseHas('capacity_reservations', [
            'reservation_id' => $reservation->id,
            'title' => 'Group Training',
            'cost' => '150.50',
            'max_people' => '10',
        ]);
    });

    it('can join a capacity reservation', function () {
        $owner = User::factory()->create();
        $sportField = SportField::factory()->create();
        $tomorrow = now()->addDay();

        $reservation = Reservation::factory()
            ->forUser($owner)
            ->forSportFields([$sportField->id])
            ->create([
                'type' => ReservationType::Capacity,
                'start_time' => $tomorrow->copy()->setTime(10, 0),
                'end_time' => $tomorrow->copy()->setTime(11, 0),
            ]);

        $reservation->capacity()->create([
            'title' => 'Yoga Class',
            'cost' => 10,
            'max_people' => 5
        ]);

        $attendee = User::factory()->create();
        auth()->login($attendee);

        $this->visit(route('sport-field.view', $sportField))
            ->assertSee('Yoga Class')
            ->click('Yoga Class')
            ->assertSee(__('Attend'))
            ->click('text=' . __('Attend'))
            ->assertSee(__('toast.attend_success_self'));

        assertDatabaseHas('reservation_attendees', [
            'capacity_reservation_id' => $reservation->capacity->id,
            'user_id' => $attendee->id,
        ]);
    });

    it('can leave a capacity reservation', function () {
        $owner = User::factory()->create();
        $sportField = SportField::factory()->create();
        $tomorrow = now()->addDay();

        $reservation = Reservation::factory()
            ->forUser($owner)
            ->forSportFields([$sportField->id])
            ->create([
                'type' => ReservationType::Capacity,
                'start_time' => $tomorrow->copy()->setTime(14, 0),
                'end_time' => $tomorrow->copy()->setTime(15, 0),
            ]);

        $capacity = $reservation->capacity()->create([
            'title' => 'Pilates Session',
            'cost' => 12,
            'max_people' => 8
        ]);

        $attendee = User::factory()->create();
        $capacity->attendees()->attach($attendee->id);

        auth()->login($attendee);

        $this->visit(route('sport-field.view', $sportField))
            ->assertSee('Pilates Session')
            ->click('Pilates Session')
            ->assertSee(__('Cancel attendance'))
            ->click(__('Cancel attendance'))
            ->assertSee(__('toast.remove_attend_success_self'));

        assertDatabaseMissing('reservation_attendees', [
            'capacity_reservation_id' => $capacity->id,
            'user_id' => $attendee->id,
        ]);
    });
});
