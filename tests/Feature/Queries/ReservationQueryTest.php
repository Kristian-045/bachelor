<?php

use App\Models\Reservation;
use App\Models\User;
use App\Queries\ReservationQuery;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
    // User with no special permissions
});

test('it filters user own reservations when applyPermissionScope is used', function () {
    // 1. Create a reservation owned by the user
    $reservation = Reservation::factory()->create([
        'reserver_id' => $this->user->id,
        'reserver_type' => User::class,
    ]);

    // 2. Act as the user
    actingAs($this->user);

    // 3. Run the query with applyPermissionScope
    $queryHelper = new ReservationQuery();
    $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

    // 4. Assert that the reservation IS found
    expect($results->pluck('id'))->toContain($reservation->id);
});

test('it filters group reservations when applyPermissionScope is used', function () {
    // 1. Create a group and add user to it with manage_reservation_group permission
    $group = \App\Models\Group::factory()->create();
    $role = \App\Models\Role::factory()->create(['group_id' => $group->id]);
    $role->permissions()->attach(\App\Models\Permission::where('code', 'manage_reservation_group')->first());
    $this->user->groups()->attach($group, ['role_id' => $role->id]);

    // 2. Create a reservation for that group
    $reservation = Reservation::factory()->create([
        'reserver_id' => $group->id,
        'reserver_type' => \App\Models\Group::class,
    ]);

    // 3. Act as the user
    actingAs($this->user);

    // 4. Run the query
    $queryHelper = new ReservationQuery();
    $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

    // 5. Assert that the group reservation IS found
    expect($results->pluck('id'))->toContain($reservation->id);
});

test('it hides other users reservations when applyPermissionScope is used', function () {
    // 1. Create another user and their reservation
    $otherUser = User::factory()->create();
    $reservation = Reservation::factory()->create([
        'reserver_id' => $otherUser->id,
        'reserver_type' => User::class,
    ]);

    // 2. Act as the first user
    actingAs($this->user);

    // 3. Run the query
    $queryHelper = new ReservationQuery();
    $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation')->get();

    // 4. Assert that the other user's reservation is NOT found
    expect($results->pluck('id'))->not->toContain($reservation->id);
});
