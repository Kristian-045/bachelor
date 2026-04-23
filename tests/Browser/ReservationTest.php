<?php

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Reservation', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
    });

    it('can create a reservation as a user', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create();

        auth()->login($user);

        $date = Carbon::now()->addDays(2)->format('Y-m-d');

        $this->visit(route('reservation.create'))
            ->select('@reservation_data-sport_field_id', (string)$sportField->id)
            ->fill('@reservation_data-date', $date)
            ->select('@reservation_data-start_time', '10:00')
            ->select('@reservation_data-end_time', '11:00')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.reservation_created_successfully'));

        assertDatabaseHas('reservations', [
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
            'start_time' => $date . ' 10:00:00',
            'end_time' => $date . ' 11:00:00',
        ]);
    });

    it('can delete a reservation as a user', function () {
        $user = User::factory()->create();
        $reservation = Reservation::factory()->upcoming()->forUser($user)->create();

        auth()->login($user);

        $this->visit(route('reservation.view', $reservation))
            ->click('@delete-reservation-button')
            ->assertSee(__('Delete reservation'))
            ->click("@confirm-delete-reservation-{$reservation->id}")
            ->assertPathIs(route('home', absolute: false))
            ->assertSee(__('toast.reservation_deleted_successfully'));

        assertDatabaseMissing('reservations', [
            'id' => $reservation->id,
        ]);
    });

    it('can create a reservation as a guest', function () {
        $sportField = SportField::factory()->create();
        $date = Carbon::now()->addDays(3)->format('Y-m-d');

        $this->visit(route('reservation.create'))
            ->fill('@guest_data-name', 'Guest User')
            ->fill('@guest_data-email', 'guest@example.com')
            ->fill('@guest_data-phone', '0987654321')
            ->check('@guest_data-gdpr_agreement')
            ->select('@reservation_data-sport_field_id', (string)$sportField->id)
            ->fill('@reservation_data-date', $date)
            ->select('@reservation_data-start_time', '14:00')
            ->select('@reservation_data-end_time', '15:00')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.reservation_created_successfully_needs_verification'));

        assertDatabaseHas('guests', [
            'name' => 'Guest User',
            'email' => 'guest@example.com',
        ]);

        $guest = Guest::where('email', 'guest@example.com')->first();

        assertDatabaseHas('reservations', [
            'reserver_id' => $guest->id,
            'reserver_type' => Guest::class,
            'sport_field_id' => $sportField->id,
            'start_time' => $date . ' 14:00:00',
            'end_time' => $date . ' 15:00:00',
        ]);
    });

    it('can search for a reserver when creating a reservation', function () {
        $admin = $this->userWithPermissions('manage_reservation_global');
        $user1 = User::factory()->create(['name' => 'jan_', 'email' => 'jan_@gmail.com']);
        $user2 = User::factory()->create(['name' => 'ema_', 'email' => 'ema_@gmail.com']);

        auth()->login($admin);

        $this->visit(route('reservation.create'))
            ->click('@reserver-search')
            ->typeSlowly('[data-test="reserver-search"] input[x-ref="searchInput"]', 'ema_')
            ->wait(0.3)
            ->assertDontSee($user1->email)
            ->assertSee($user2->email);
    });

    it('can update a reservation as a guest', function () {
        $guest = Guest::factory()->create();
        $plain_token = Str::random(64);

        $start = Carbon::now()->addDays(2)->setTime(10, 0);
        $end = $start->copy()->addHour();

        $reservation = Reservation::factory()
            ->upcoming()
            ->forGuest($guest)
            ->create([
                'start_time' => $start,
                'end_time' => $end,
                'token' => Hash::make($plain_token),
            ]);

        $newDate = Carbon::now()->addDays(5)->format('Y-m-d');

        $this->visit(route('reservation.edit', ['reservation' => $reservation, 'token' => $plain_token]))
            ->fill('@reservation_data-date', $newDate)
            ->click('@create-reservation-button')
            ->assertSee(__('toast.reservation_updated_successfully'));

        assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'start_time' => $newDate . ' 10:00:00',
        ]);
    });

    it('can delete a reservation as a guest', function () {
        $guest = Guest::factory()->create();
        $plain_token = Str::random(64);
        $reservation = Reservation::factory()
            ->upcoming()
            ->forGuest($guest)
            ->create([
                'token' => Hash::make($plain_token),
            ]);

        $this->visit(route('reservation.view', ['reservation' => $reservation, 'token' => $plain_token]))
            ->click('@delete-reservation-button')
            ->assertSee(__('Delete reservation'))
            ->click("@confirm-delete-reservation-{$reservation->id}")
            ->assertPathIs(route('home', absolute: false))
            ->assertSee(__('toast.reservation_deleted_successfully'));

        assertDatabaseMissing('reservations', [
            'id' => $reservation->id,
        ]);
    });

    it('can verify a guest reservation via signed link', function () {
        $guest = Guest::factory()->create();
        $reservation = Reservation::factory()
            ->unverified()
            ->upcoming()
            ->forGuest($guest)
            ->create();

        // Generate signed URL
        $url = URL::signedRoute('reservation.verify-guest', ['reservation' => $reservation]);

        $this->visit($url)
            ->assertSee(__('toast.reservation_successfully_verified'))
            ->assertPathIs(route('reservation.view', ['reservation' => $reservation], absolute: false))
            ->assertSee($guest->name);

        expect($reservation->fresh()->verified_at)->not->toBeNull();
    });

    it('can create an unavailability reservation', function () {
        $admin = $this->userWithPermissions('manage_unavailability_global');
        $sportField = SportField::factory()->create();

        auth()->login($admin);

        $date = Carbon::now()->addDays(2)->format('Y-m-d');

        $this->visit(route('reservation.create'))
            ->select('@reservation_data-sport_field_id', (string)$sportField->id)
            ->fill('@reservation_data-date', $date)
            ->select('@reservation_data-start_time', '08:00')
            ->select('@reservation_data-end_time', '12:00')
            ->select('@reservation_data-type', \App\Data\ReservationType::Unavailability->value)
            ->wait(0.5)
            ->fill('@reservation_data-type_data-reason', 'Main Field Maintenance')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.reservation_created_successfully'));

        assertDatabaseHas('reservations', [
            'reserver_id' => $admin->id,
            'reserver_type' => User::class,
            'type' => \App\Data\ReservationType::Unavailability->value,
            'sport_field_id' => $sportField->id,
        ]);

        $reservation = Reservation::where('type', \App\Data\ReservationType::Unavailability->value)->first();

        assertDatabaseHas('unavailabilities', [
            'reservation_id' => $reservation->id,
            'reason' => 'Main Field Maintenance',
        ]);
    });
});
