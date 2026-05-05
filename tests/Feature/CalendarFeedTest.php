<?php

use App\Models\User;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\CapacityReservation;
use App\Data\ReservationType;
use Illuminate\Support\Str;

describe('CalendarFeedController - index', function () {
    it('is accessible via token', function () {
        $user = User::factory()->create();
        
        // Ensure token is generated
        expect($user->calendar_token)->not->toBeNull();

        $response = $this->get(route('calendar.feed', ['token' => $user->calendar_token]));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
        $response->assertSee('BEGIN:VCALENDAR');
    });

    it('returns 404 for invalid token', function () {
        $response = $this->get(route('calendar.feed', ['token' => 'invalid-token']));

        $response->assertStatus(404);
    });

    it('includes user reservations', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create(['name' => 'Tennis Court']);
        
        $reservation = Reservation::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
            'start_time' => now()->addDay()->setTime(10, 0),
            'end_time' => now()->addDay()->setTime(11, 0),
            'type' => ReservationType::Normal,
        ]);

        $response = $this->get(route('calendar.feed', ['token' => $user->calendar_token]));

        $response->assertStatus(200);
        // Check without the SUMMARY prefix to avoid issues with folding or formatting
        $response->assertSee('Tennis Court');
    });

    it('includes capacity reservation title', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create(['name' => 'Main Hall']);
        
        $reservation = Reservation::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
            'start_time' => now()->addDay()->setTime(14, 0),
            'end_time' => now()->addDay()->setTime(15, 0),
            'type' => ReservationType::Capacity,
        ]);

        CapacityReservation::factory()->create([
            'reservation_id' => $reservation->id,
            'title' => 'Yoga Class',
        ]);

        $response = $this->get(route('calendar.feed', ['token' => $user->calendar_token]));

        $response->assertStatus(200);
        $response->assertSee('Yoga Class - Main Hall');
    });

    it('does not include old reservations beyond 3 months', function () {
        $user = User::factory()->create();
        $sportField = SportField::factory()->create(['name' => 'Old Court']);
        
        $reservation = Reservation::factory()->create([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
            'start_time' => now()->subMonths(4),
            'end_time' => now()->subMonths(4)->addHour(),
            'type' => ReservationType::Normal,
        ]);

        $response = $this->get(route('calendar.feed', ['token' => $user->calendar_token]));

        $response->assertStatus(200);
        $response->assertDontSee('Old Court');
    });

    it('includes reservations from user groups', function () {
        $user = User::factory()->create();
        $group = App\Models\Group::factory()->create();
        $user->groups()->attach($group->id, ['role_id' => App\Models\Role::factory()->create(['group_id' => $group->id])->id]);
        
        $sportField = SportField::factory()->create(['name' => 'Group Court']);
        
        Reservation::factory()->create([
            'reserver_id' => $group->id,
            'reserver_type' => App\Models\Group::class,
            'sport_field_id' => $sportField->id,
            'start_time' => now()->addDay()->setTime(16, 0),
            'end_time' => now()->addDay()->setTime(17, 0),
            'type' => ReservationType::Normal,
        ]);

        $response = $this->get(route('calendar.feed', ['token' => $user->calendar_token]));

        $response->assertStatus(200);
        $response->assertSee('Group Court');
    });

    it('includes capacity reservations where user is an attendee', function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $sportField = SportField::factory()->create(['name' => 'Attendee Court']);

        $reservation = Reservation::factory()->create([
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class,
            'sport_field_id' => $sportField->id,
            'start_time' => now()->addDay()->setTime(12, 0),
            'end_time' => now()->addDay()->setTime(13, 0),
            'type' => ReservationType::Capacity,
        ]);

        $capacity = CapacityReservation::factory()->create([
            'reservation_id' => $reservation->id,
            'title' => 'Yoga For Everyone',
        ]);

        $capacity->attendees()->attach($user->id);

        $response = $this->get(route('calendar.feed', ['token' => $user->calendar_token]));

        $response->assertStatus(200);
        $response->assertSee('Yoga For Everyone - Attendee Court');
    });

    it('invalidates old link after regenerating token', function () {
        $user = User::factory()->create();
        $oldToken = $user->calendar_token;

        // Simulate regeneration (similar to Livewire component logic)
        $user->calendar_token = Str::random(60);
        $user->save();

        // Old token should now 404
        $this->get(route('calendar.feed', ['token' => $oldToken]))->assertStatus(404);
        
        // New token should work
        $this->get(route('calendar.feed', ['token' => $user->calendar_token]))->assertStatus(200);
    });
});
