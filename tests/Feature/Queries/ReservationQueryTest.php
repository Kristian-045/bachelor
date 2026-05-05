<?php

use App\Data\ReservationType;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\Guest;
use App\Models\Permission;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\SportField;
use App\Models\User;
use App\Queries\ReservationQuery;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
});

describe('ReservationQuery', function () {
    it('filters user own reservations when applyPermissionScope is used', function () {
        $reservation = Reservation::factory()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]);

        actingAs($this->user);

        $queryHelper = new ReservationQuery;
        $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

        expect($results->pluck('id'))->toContain($reservation->id);
    });

    it('filters group reservations when applyPermissionScope is used', function () {
        $group = Group::factory()->create();
        $role = Role::factory()->create(['group_id' => $group->id]);
        $role->permissions()->attach(Permission::where('code', 'manage_reservation_group')->first());
        $this->user->groups()->attach($group, ['role_id' => $role->id]);

        $reservation = Reservation::factory()->create([
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
        ]);

        actingAs($this->user);

        $queryHelper = new ReservationQuery;
        $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

        expect($results->pluck('id'))->toContain($reservation->id);
    });

    it('hides other users reservations when applyPermissionScope is used', function () {
        $otherUser = User::factory()->create();
        $reservation = Reservation::factory()->create([
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class,
        ]);

        actingAs($this->user);

        $queryHelper = new ReservationQuery;
        $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

        expect($results->pluck('id'))->not->toContain($reservation->id);
    });

    it('filters by reservers', function () {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $res1 = Reservation::factory()->forUser($user1)->create();
        $res2 = Reservation::factory()->forUser($user2)->create();

        $queryHelper = new ReservationQuery;

        // Filter for user 1
        $results = $queryHelper->query(['filter' => ['reservers' => "User:{$user1->id}"]])->get();
        expect($results->pluck('id'))->toContain($res1->id)->not->toContain($res2->id);

        // Filter for both
        $results = $queryHelper->query(['filter' => ['reservers' => ["User:{$user1->id}", "User:{$user2->id}"]]])->get();
        expect($results->pluck('id'))->toContain($res1->id, $res2->id);

        // Filter by array of arrays
        $results = $queryHelper->query(['filter' => ['reservers' => [['reserver_id' => $user1->id, 'reserver_type' => User::class]]]])->get();
        expect($results->pluck('id'))->toContain($res1->id)->not->toContain($res2->id);

        // Filter by User with attendance (User is not a direct reserver but an attendee)
        $resCapacity = Reservation::factory()->capacity()->create();
        CapacityReservation::factory()->forReservation($resCapacity)->create();
        $resCapacity->refresh()->capacity->attendees()->attach($user1);
        $results = $queryHelper->query(['filter' => ['reservers' => "User:{$user1->id}"]])->get();
        expect($results->pluck('id'))->toContain($resCapacity->id);

        // Blank reservers
        $results = $queryHelper->query(['filter' => ['reservers' => '']])->get();
        expect($results->pluck('id'))->toContain($res1->id, $res2->id, $resCapacity->id);
    });

    it('filters by sport_fields with array and handles blank', function () {
        $field1 = SportField::factory()->create();
        $field2 = SportField::factory()->create();

        $res1 = Reservation::factory()->create(['sport_field_id' => $field1->id]);
        $res2 = Reservation::factory()->create(['sport_field_id' => $field2->id]);

        $queryHelper = new ReservationQuery;

        // Single ID
        $results = $queryHelper->query(['filter' => ['sport_fields' => $field1->id]])->get();
        expect($results->pluck('id'))->toContain($res1->id)->not->toContain($res2->id);

        // Array of IDs
        $results = $queryHelper->query(['filter' => ['sport_fields' => [$field1->id, $field2->id]]])->get();
        expect($results->pluck('id'))->toContain($res1->id, $res2->id);

        // Blank
        $results = $queryHelper->query(['filter' => ['sport_fields' => '']])->get();
        expect($results->pluck('id'))->toContain($res1->id, $res2->id);
    });

    it('filters by template_id', function () {
        $template1 = \App\Models\ReservationTemplate::factory()->create();
        $template2 = \App\Models\ReservationTemplate::factory()->create();

        $res1 = Reservation::factory()->create(['template_id' => $template1->id]);
        $res2 = Reservation::factory()->create(['template_id' => $template2->id]);
        $res3 = Reservation::factory()->create(['template_id' => null]);

        $queryHelper = new ReservationQuery;

        // Single ID
        $results = $queryHelper->query(['filter' => ['template_id' => $template1->id]])->get();
        expect($results->pluck('id'))->toContain($res1->id)->not->toContain($res2->id, $res3->id);

        // Array of IDs
        $results = $queryHelper->query(['filter' => ['template_id' => [$template1->id, $template2->id]]])->get();
        expect($results->pluck('id'))->toContain($res1->id, $res2->id)->not->toContain($res3->id);
    });

    it('handles blank in type and date filters', function () {
        $res1 = Reservation::factory()->create(['type' => ReservationType::Normal, 'start_time' => '2026-01-01 10:00:00']);
        $queryHelper = new ReservationQuery;

        $results = $queryHelper->query(['filter' => ['type' => '', 'date_from' => '', 'date_to' => '']])->get();
        expect($results->pluck('id'))->toContain($res1->id);
    });

    it('sorts by sport_field_name', function () {
        $fieldA = SportField::factory()->create(['name' => 'Alpha Field']);
        $fieldB = SportField::factory()->create(['name' => 'Beta Field']);

        $resA = Reservation::factory()->create(['sport_field_id' => $fieldA->id]);
        $resB = Reservation::factory()->create(['sport_field_id' => $fieldB->id]);

        $queryHelper = new ReservationQuery;

        // Asc
        $results = $queryHelper->query(['sort' => 'sport_field_name'])->get();
        expect($results[0]->id)->toBe($resA->id)
            ->and($results[1]->id)->toBe($resB->id);

        // Desc
        $results = $queryHelper->query(['sort' => '-sport_field_name'])->get();
        expect($results[0]->id)->toBe($resB->id)
            ->and($results[1]->id)->toBe($resA->id);
    });

    it('sorts by reserver_name including Guest and Group', function () {
        $user = User::factory()->create(['name' => 'Alice']);
        $group = Group::factory()->create(['name' => 'Bob Group']);
        $guest = Guest::factory()->create(['name' => 'Charlie Guest']);

        $resUser = Reservation::factory()->forUser($user)->create();
        $resGroup = Reservation::factory()->forGroup($group)->create();
        $resGuest = Reservation::factory()->forGuest($guest)->create();

        $queryHelper = new ReservationQuery;

        $results = $queryHelper->query(['sort' => 'reserver_name'])->get();
        expect($results[0]->id)->toBe($resUser->id)
            ->and($results[1]->id)->toBe($resGroup->id)
            ->and($results[2]->id)->toBe($resGuest->id);
    });

    it('appends extra permission scopes for attendees', function () {
        $user = User::factory()->create();
        $resCapacity = Reservation::factory()->capacity()->create();
        CapacityReservation::factory()->forReservation($resCapacity)->create();
        $resCapacity->refresh()->capacity->attendees()->attach($user);

        actingAs($user);

        $queryHelper = new ReservationQuery;
        // Use applyPermissionScope which calls appendExtraPermissionScopes internally via BaseQuery
        $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

        expect($results->pluck('id'))->toContain($resCapacity->id);
    });

    it('filters by date range', function () {
        $res1 = Reservation::factory()->create(['start_time' => '2026-01-01 10:00:00']);
        $res2 = Reservation::factory()->create(['start_time' => '2026-01-05 10:00:00']);
        $res3 = Reservation::factory()->create(['start_time' => '2026-01-10 10:00:00']);

        $queryHelper = new ReservationQuery;

        $results = $queryHelper->query(['filter' => ['date_from' => '2026-01-04', 'date_to' => '2026-01-06']])->get();
        expect($results->pluck('id'))->toContain($res2->id)->not->toContain($res1->id, $res3->id);
    });

    it('filters by type', function () {
        $resNormal = Reservation::factory()->create(['type' => ReservationType::Normal]);
        $resCapacity = Reservation::factory()->create(['type' => ReservationType::Capacity]);

        $queryHelper = new ReservationQuery;

        $results = $queryHelper->query(['filter' => ['type' => ReservationType::Capacity->value]])->get();
        expect($results->pluck('id'))->toContain($resCapacity->id)->not->toContain($resNormal->id);
    });

    it('filters by verified status', function () {
        $resVerified = Reservation::factory()->create(['verified_at' => now()]);
        $resUnverified = Reservation::factory()->create(['verified_at' => null]);

        $queryHelper = new ReservationQuery;

        $results = $queryHelper->query(['filter' => ['verified' => 'yes']])->get();
        expect($results->pluck('id'))->toContain($resVerified->id)->not->toContain($resUnverified->id);

        $results = $queryHelper->query(['filter' => ['verified' => 'no']])->get();
        expect($results->pluck('id'))->toContain($resUnverified->id)->not->toContain($resVerified->id);
    });

    it('sorts by start_time', function () {
        $resOld = Reservation::factory()->create(['start_time' => '2025-01-01 10:00:00']);
        $resNew = Reservation::factory()->create(['start_time' => '2026-01-01 10:00:00']);

        $queryHelper = new ReservationQuery;

        // Ascending
        $results = $queryHelper->query(['sort' => 'start_time'])->get();
        expect($results[0]->id)->toBe($resOld->id)
            ->and($results[1]->id)->toBe($resNew->id);

        // Descending
        $results = $queryHelper->query(['sort' => '-start_time'])->get();
        expect($results[0]->id)->toBe($resNew->id)
            ->and($results[1]->id)->toBe($resOld->id);
    });

    it('sorts by reserver_name', function () {
        $userA = User::factory()->create(['name' => 'Alice']);
        $userB = User::factory()->create(['name' => 'Bob']);

        $resA = Reservation::factory()->forUser($userA)->create();
        $resB = Reservation::factory()->forUser($userB)->create();

        $queryHelper = new ReservationQuery;

        $results = $queryHelper->query(['sort' => 'reserver_name'])->get();
        expect($results[0]->id)->toBe($resA->id)
            ->and($results[1]->id)->toBe($resB->id);

        $results = $queryHelper->query(['sort' => '-reserver_name'])->get();
        expect($results[0]->id)->toBe($resB->id)
            ->and($results[1]->id)->toBe($resA->id);
    });
});
