<?php

use App\Models\CapacityReservation;
use App\Models\ReservationAttendee;
use App\Models\User;
use App\Queries\ReservationAttendeeQuery;
use Carbon\Carbon;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = User::factory()->create();
    actingAs($this->admin);
});

describe('ReservationAttendeeQuery - query', function () {
    it('it filters by user_id', function () {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $cr = CapacityReservation::factory()->create();

        $cr->attendees()->attach($user1);
        $cr->attendees()->attach($user2);

        $att1 = ReservationAttendee::where('user_id', $user1->id)->first();
        $att2 = ReservationAttendee::where('user_id', $user2->id)->first();

        $queryHelper = new ReservationAttendeeQuery;

        $results = $queryHelper->query(['filter' => ['user_id' => $user1->id]])->get();
        expect($results->pluck('id'))->toContain($att1->id)->not->toContain($att2->id);
    });

    it('it filters by capacity_reservation_id', function () {
        $user = User::factory()->create();
        $cr1 = CapacityReservation::factory()->create();
        $cr2 = CapacityReservation::factory()->create();

        $cr1->attendees()->attach($user);
        $cr2->attendees()->attach($user);

        $att1 = ReservationAttendee::where('capacity_reservation_id', $cr1->id)->first();
        $att2 = ReservationAttendee::where('capacity_reservation_id', $cr2->id)->first();

        $queryHelper = new ReservationAttendeeQuery;

        $results = $queryHelper->query(['filter' => ['capacity_reservation_id' => $cr1->id]])->get();
        expect($results->pluck('id'))->toContain($att1->id)->not->toContain($att2->id);
    });

    it('it sorts attendees', function () {
        $user = User::factory()->create();
        $cr = CapacityReservation::factory()->create();

        // Use setTestNow to control timestamps
        $dateOld = now()->subDays(5);
        Carbon::setTestNow($dateOld);
        $cr->attendees()->attach($user);

        $dateNew = now()->addDays(5);
        Carbon::setTestNow($dateNew);
        $cr->attendees()->attach(User::factory()->create());

        // Reset time
        Carbon::setTestNow();

        $results = (new ReservationAttendeeQuery)->query(['sort' => 'created_at'])->get();

        expect($results)->toHaveCount(2);
        // Sort asc: oldest first
        expect($results[0]->created_at->format('Y-m-d'))->toBe($dateOld->format('Y-m-d'))
            ->and($results[1]->created_at->format('Y-m-d'))->toBe($dateNew->format('Y-m-d'));

        $results = (new ReservationAttendeeQuery)->query(['sort' => '-created_at'])->get();
        // Sort desc: newest first
        expect($results[0]->created_at->format('Y-m-d'))->toBe($dateNew->format('Y-m-d'))
            ->and($results[1]->created_at->format('Y-m-d'))->toBe($dateOld->format('Y-m-d'));
    });

    it('includes user and capacityReservation', function () {
        $user = User::factory()->create();
        $cr = CapacityReservation::factory()->create();
        $cr->attendees()->attach($user);

        $queryHelper = new ReservationAttendeeQuery;
        $result = $queryHelper->query(['include' => 'user,capacityReservation'])->first();

        expect($result->relationLoaded('user'))->toBeTrue()
            ->and($result->relationLoaded('capacityReservation'))->toBeTrue();
    });
});
