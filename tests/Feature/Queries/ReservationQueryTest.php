<?php

use App\Data\ReservationType;
use App\Models\Group;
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

test('it filters user own reservations when applyPermissionScope is used', function () {
    $reservation = Reservation::factory()->create([
        'reserver_id' => $this->user->id,
        'reserver_type' => User::class,
    ]);

    actingAs($this->user);

    $queryHelper = new ReservationQuery();
    $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

    expect($results->pluck('id'))->toContain($reservation->id);
});

test('it filters group reservations when applyPermissionScope is used', function () {
    $group = Group::factory()->create();
    $role = Role::factory()->create(['group_id' => $group->id]);
    $role->permissions()->attach(Permission::where('code', 'manage_reservation_group')->first());
    $this->user->groups()->attach($group, ['role_id' => $role->id]);

    $reservation = Reservation::factory()->create([
        'reserver_id' => $group->id,
        'reserver_type' => Group::class,
    ]);

    actingAs($this->user);

    $queryHelper = new ReservationQuery();
    $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

    expect($results->pluck('id'))->toContain($reservation->id);
});

test('it hides other users reservations when applyPermissionScope is used', function () {
    $otherUser = User::factory()->create();
    $reservation = Reservation::factory()->create([
        'reserver_id' => $otherUser->id,
        'reserver_type' => User::class,
    ]);

    actingAs($this->user);

    $queryHelper = new ReservationQuery();
    $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

    expect($results->pluck('id'))->not->toContain($reservation->id);
});

test('it filters by reservers', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $res1 = Reservation::factory()->forUser($user1)->create();
    $res2 = Reservation::factory()->forUser($user2)->create();

    $queryHelper = new ReservationQuery();

    // Filter for user 1
    $results = $queryHelper->query(['filter' => ['reservers' => "User:{$user1->id}"]])->get();
    expect($results->pluck('id'))->toContain($res1->id)->not->toContain($res2->id);

    // Filter for both
    $results = $queryHelper->query(['filter' => ['reservers' => ["User:{$user1->id}", "User:{$user2->id}"]]])->get();
    expect($results->pluck('id'))->toContain($res1->id, $res2->id);
});

test('it filters by sport_fields', function () {
    $field1 = SportField::factory()->create();
    $field2 = SportField::factory()->create();

    $res1 = Reservation::factory()->create(['sport_field_id' => $field1->id]);
    $res2 = Reservation::factory()->create(['sport_field_id' => $field2->id]);

    $queryHelper = new ReservationQuery();

    $results = $queryHelper->query(['filter' => ['sport_fields' => $field1->id]])->get();
    expect($results->pluck('id'))->toContain($res1->id)->not->toContain($res2->id);
});

test('it filters by date range', function () {
    $res1 = Reservation::factory()->create(['start_time' => '2026-01-01 10:00:00']);
    $res2 = Reservation::factory()->create(['start_time' => '2026-01-05 10:00:00']);
    $res3 = Reservation::factory()->create(['start_time' => '2026-01-10 10:00:00']);

    $queryHelper = new ReservationQuery();

    $results = $queryHelper->query(['filter' => ['date_from' => '2026-01-04', 'date_to' => '2026-01-06']])->get();
    expect($results->pluck('id'))->toContain($res2->id)->not->toContain($res1->id, $res3->id);
});

test('it filters by type', function () {
    $resNormal = Reservation::factory()->create(['type' => ReservationType::Normal]);
    $resCapacity = Reservation::factory()->create(['type' => ReservationType::Capacity]);

    $queryHelper = new ReservationQuery();

    $results = $queryHelper->query(['filter' => ['type' => ReservationType::Capacity->value]])->get();
    expect($results->pluck('id'))->toContain($resCapacity->id)->not->toContain($resNormal->id);
});

test('it filters by verified status', function () {
    $resVerified = Reservation::factory()->create(['verified_at' => now()]);
    $resUnverified = Reservation::factory()->create(['verified_at' => null]);

    $queryHelper = new ReservationQuery();

    $results = $queryHelper->query(['filter' => ['verified' => 'yes']])->get();
    expect($results->pluck('id'))->toContain($resVerified->id)->not->toContain($resUnverified->id);

    $results = $queryHelper->query(['filter' => ['verified' => 'no']])->get();
    expect($results->pluck('id'))->toContain($resUnverified->id)->not->toContain($resVerified->id);
});

test('it sorts by start_time', function () {
    $resOld = Reservation::factory()->create(['start_time' => '2025-01-01 10:00:00']);
    $resNew = Reservation::factory()->create(['start_time' => '2026-01-01 10:00:00']);

    $queryHelper = new ReservationQuery();

    // Ascending
    $results = $queryHelper->query(['sort' => 'start_time'])->get();
    expect($results[0]->id)->toBe($resOld->id)
        ->and($results[1]->id)->toBe($resNew->id);

    // Descending
    $results = $queryHelper->query(['sort' => '-start_time'])->get();
    expect($results[0]->id)->toBe($resNew->id)
        ->and($results[1]->id)->toBe($resOld->id);
});

test('it sorts by reserver_name', function () {
    $userA = User::factory()->create(['name' => 'Alice']);
    $userB = User::factory()->create(['name' => 'Bob']);

    $resA = Reservation::factory()->forUser($userA)->create();
    $resB = Reservation::factory()->forUser($userB)->create();

    $queryHelper = new ReservationQuery();

    $results = $queryHelper->query(['sort' => 'reserver_name'])->get();
    expect($results[0]->id)->toBe($resA->id)
        ->and($results[1]->id)->toBe($resB->id);

    $results = $queryHelper->query(['sort' => '-reserver_name'])->get();
    expect($results[0]->id)->toBe($resB->id)
        ->and($results[1]->id)->toBe($resA->id);
});
