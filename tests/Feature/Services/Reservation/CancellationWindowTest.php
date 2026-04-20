<?php

use App\Data\ReservationType;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Models\Setting;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = SportField::factory()->create([
        'opening_hours' => array_fill(0, 7, [
            'open' => '08:00',
            'close' => '22:00',
            'closed' => false,
        ]),
    ]);
    
    // Ensure we have a clean settings state
    Setting::updateOrCreate(['key' => 'reservation_cancel_window'], [
        'value' => 30,
        'value_type' => \App\Data\SettingType::INT,
    ]);

    $this->user = User::factory()->create();
    $this->manager = $this->userWithPermissions('manage_reservation_global');
});

describe('Reservation Cancellation Window', function () {

    it('prevents user from deleting reservation inside the cancellation window', function () {
        actingAs($this->user);
        
        // Start time is 15 minutes from now (inside 30min window)
        $startTime = Carbon::now()->addMinutes(15);
        
        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHour(),
        ]);

        $result = $this->service->destroy($reservation);

        expect($result->isError())->toBeTrue();
    });

    it('allows user to delete reservation outside the cancellation window', function () {
        actingAs($this->user);
        
        // Start time is 45 minutes from now (outside 30min window)
        $startTime = Carbon::now()->addMinutes(45);
        
        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHour(),
        ]);

        $result = $this->service->destroy($reservation);

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents guest from deleting reservation inside the cancellation window even with valid token', function () {
        $plainToken = Str::random(64);
        $startTime = Carbon::now()->addMinutes(15);
        
        $guestReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'type' => ReservationType::Normal,
            'reserver_type' => Guest::class,
            'reserver_id' => Guest::factory()->create()->id,
            'token' => Hash::make($plainToken),
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHour(),
        ]);

        $result = $this->service->destroy($guestReservation, $plainToken);

        expect($result->isError())->toBeTrue();
    });

    it('allows manager to delete reservation inside the cancellation window', function () {
        actingAs($this->manager);
        
        $startTime = Carbon::now()->addMinutes(15);
        
        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHour(),
        ]);

        $result = $this->service->destroy($reservation);

        expect($result->isSuccess())->toBeTrue();
    });

    it('respects a custom cancellation window from settings', function () {
        // Change window to 60 minutes
        Setting::updateOrCreate(['key' => 'reservation_cancel_window'], ['value' => 60]);
        
        actingAs($this->user);
        
        // Start time is 45 minutes from now (now inside the new 60min window)
        $startTime = Carbon::now()->addMinutes(45);
        
        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHour(),
        ]);

        $result = $this->service->destroy($reservation);

        expect($result->isError())->toBeTrue();
    });

    it('prevents user from updating reservation inside the cancellation window', function () {
        actingAs($this->user);
        
        $startTime = Carbon::now()->addMinutes(15);
        
        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHour(),
        ]);

        $data = $reservation->toArray();
        $data['date'] = $startTime->format('Y-m-d');
        $data['start_time'] = $startTime->format('H:i');
        $data['end_time'] = $startTime->copy()->addMinutes(90)->format('H:i');
        $data['type'] = $reservation->type->value;

        $result = $this->service->update($reservation, $data);

        expect($result->isError())->toBeTrue();
    });

    it('prevents user from editing reservation inside the cancellation window (policy check)', function () {
        actingAs($this->user);
        
        $startTime = Carbon::now()->addMinutes(15);
        
        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'type' => ReservationType::Normal,
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHour(),
        ]);

        // Direct policy check as the service doesn't have an 'edit' method (it's for UI)
        expect(Gate::allows('edit', $reservation))->toBeFalse();
    });
});
