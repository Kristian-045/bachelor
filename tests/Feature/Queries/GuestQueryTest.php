<?php

use App\Models\Guest;
use App\Models\User;
use App\Queries\GuestQuery;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = User::factory()->create();
    actingAs($this->admin);
});

test('it filters by name', function () {
    $guest1 = Guest::factory()->create(['name' => 'Alice Guest']);
    $guest2 = Guest::factory()->create(['name' => 'Bob Guest']);

    $queryHelper = new GuestQuery();
    
    $results = $queryHelper->query(['filter' => ['name' => 'Alice']])->get();
    expect($results->pluck('id'))->toContain($guest1->id)->not->toContain($guest2->id);
});

test('it filters by email', function () {
    $guest1 = Guest::factory()->create(['email' => 'alice@guest.com']);
    $guest2 = Guest::factory()->create(['email' => 'bob@guest.com']);

    $queryHelper = new GuestQuery();
    
    $results = $queryHelper->query(['filter' => ['email' => 'alice@guest.com']])->get();
    expect($results->pluck('id'))->toContain($guest1->id)->not->toContain($guest2->id);
});

test('it filters by trashed status', function () {
    $activeGuest = Guest::factory()->create();
    $deactivatedGuest = Guest::factory()->create(['deleted_at' => now()]);

    $queryHelper = new GuestQuery();
    
    // Default (only active)
    $results = $queryHelper->query([])->get();
    expect($results->pluck('id'))->toContain($activeGuest->id)->not->toContain($deactivatedGuest->id);

    // With trashed
    $results = $queryHelper->query(['filter' => ['trashed' => 'with']])->get();
    expect($results->pluck('id'))->toContain($activeGuest->id, $deactivatedGuest->id);
});

test('it sorts guests', function () {
    $guestA = Guest::factory()->create(['name' => 'Sort Alice', 'email' => 'z_sort@example.com']);
    $guestB = Guest::factory()->create(['name' => 'Sort Bob', 'email' => 'a_sort@example.com']);

    $queryHelper = new GuestQuery();
    
    // Sort by name asc
    $results = $queryHelper->query(['sort' => 'name'])->get();
    $sortedNames = $results->pluck('name')->filter(fn($name) => str_starts_with($name, 'Sort'))->values();
    expect($sortedNames[0])->toBe('Sort Alice')
        ->and($sortedNames[1])->toBe('Sort Bob');
    
    // Sort by name desc
    $results = $queryHelper->query(['sort' => '-name'])->get();
    $sortedNames = $results->pluck('name')->filter(fn($name) => str_starts_with($name, 'Sort'))->values();
    expect($sortedNames[0])->toBe('Sort Bob')
        ->and($sortedNames[1])->toBe('Sort Alice');
});
