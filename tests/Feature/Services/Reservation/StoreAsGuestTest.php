<?php

use App\Data\ActionResult;
use App\Data\SettingType;
use App\Events\Reservation\ReservationCreated;
use App\Data\ReservationType;
use App\Mail\Reservation\ReservationCreatedMail;
use App\Mail\Reservation\VerifyGuestReservationMail;
use App\Models\Guest;
use App\Models\SportField;
use App\Services\GuestService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = SportField::factory()->create([
        'min_booking_duration' => 60,
        'max_booking_duration' => 120,
        'opening_hours' => array_fill(0, 7, [
            'open' => '08:00',
            'close' => '22:00',
            'closed' => false,
        ]),
    ]);
    $this->start = Carbon::now()->addDay()->setTime(10, 0);
    $this->end = $this->start->copy()->addMinutes(90);

    setDayLimit(30);
});

describe('ReservationService - StoreAsGuest', function () {
// Success
    it('creates guest and reservation successfully', function () {
        $result = $this->service->storeAsGuest(validGuestReservationData(), validGuestData());

        expect($result->isSuccess() || $result->isWarning())->toBeTrue();

        $guest = Guest::where('email', 'john@example.com')->first();

        assertDatabaseHas('guests', ['email' => 'john@example.com']);
        assertDatabaseHas('reservations', [
            'id' => $result->data->id,
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
        ]);

    });

    it('fires ReservationCreated event with a plain token', function () {
        Event::fake();

        $this->service->storeAsGuest(validGuestReservationData(), validGuestData());

        Event::assertDispatched(ReservationCreated::class, function ($event) {
            return $event->plain_token !== null;
        });
    });

    it('queues VerifyGuestReservationMail when guest verification is enabled', function () {
        Mail::fake();
        setSetting('guest_email_verification_enabled', '1', SettingType::BOOL);

        $this->service->storeAsGuest(validGuestReservationData(), validGuestData());

        Mail::assertSent(VerifyGuestReservationMail::class);
        Mail::assertNotSent(ReservationCreatedMail::class);
    });

    it('queues ReservationCreatedMail when guest verification is disabled', function () {
        Mail::fake();
        setSetting('guest_email_verification_enabled', '0', SettingType::BOOL);

        $this->service->storeAsGuest(validGuestReservationData(), validGuestData());

        Mail::assertSent(ReservationCreatedMail::class);
        Mail::assertNotSent(VerifyGuestReservationMail::class);
    });

    it('stores a hashed token on the reservation', function () {
        $result = $this->service->storeAsGuest(validGuestReservationData(), validGuestData());

        assertDatabaseHas('reservations', [
            'id' => $result->data->id,
        ]);

        expect($result->data->token)->not->toBeNull();
    });

// Reservation validation failure — guest cleanup
    it('deletes guest when reservation fails', function () {
        $reservationData = validGuestReservationData(['sport_field_id' => 99999]);
        $guestData = validGuestData();

        try {
            $this->service->storeAsGuest($reservationData, $guestData);
        } catch (ValidationException $e) {
            // Expected — validation fails, but we continue to check cleanup
        }

        assertDatabaseMissing('guests', ['email' => 'john@example.com']);
    });

// Only Normal type allowed for guests
    it('denies guest reservation for non-Normal type', function () {
        $result = $this->service->storeAsGuest(
            validGuestReservationData(['type' => ReservationType::Capacity->value]),
            validGuestData()
        );

        expect($result->isError())->toBeTrue();
    });

    it('returns guest error when guest creation fails', function () {
        $reservationData = validGuestReservationData();

        $mock = Mockery::mock(GuestService::class);
        $this->app->instance(GuestService::class, $mock);
        $mock->shouldReceive('store')
            ->andReturn(ActionResult::error('error'));

        $result = $this->service->storeAsGuest($reservationData, []);

        expect($result->isError())->toBeTrue();
        assertDatabaseMissing('reservations', [
            'sport_field_id' => $reservationData['sport_field_id'],
            'start_time' => $reservationData['start_time'],
        ]);
    });
});
