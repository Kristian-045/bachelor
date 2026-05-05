<?php

use App\Models\Guest;
use App\Models\User;
use App\Queries\GuestQuery;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = User::factory()->create();
    actingAs($this->admin);
});

describe('GuestQuery - query', function () {
    it('it filters by name', function () {
        $guest1 = Guest::factory()->create(['name' => 'Alice Guest']);
        $guest2 = Guest::factory()->create(['name' => 'Bob Guest']);

        $queryHelper = new GuestQuery;

        $results = $queryHelper->query(['filter' => ['name' => 'Alice']])->get();
        expect($results->pluck('id'))->toContain($guest1->id)->not->toContain($guest2->id);
    });

    it('it filters by email', function () {
        $guest1 = Guest::factory()->create(['email' => 'alice@guest.com']);
        $guest2 = Guest::factory()->create(['email' => 'bob@guest.com']);

        $queryHelper = new GuestQuery;

        $results = $queryHelper->query(['filter' => ['email' => 'alice@guest.com']])->get();
        expect($results->pluck('id'))->toContain($guest1->id)->not->toContain($guest2->id);
    });

    it('it filters by trashed status', function () {
        $activeGuest = Guest::factory()->create();
        $deactivatedGuest = Guest::factory()->create(['deleted_at' => now()]);

        $queryHelper = new GuestQuery;

        // Default (only active)
        $results = $queryHelper->query([])->get();
        expect($results->pluck('id'))->toContain($activeGuest->id)->not->toContain($deactivatedGuest->id);

        // With trashed
        $results = $queryHelper->query(['filter' => ['trashed' => 'with']])->get();
        expect($results->pluck('id'))->toContain($activeGuest->id, $deactivatedGuest->id);
    });

    it('it sorts guests', function () {
        $guestA = Guest::factory()->create(['name' => 'Sort Alice', 'email' => 'z_sort@example.com']);
        $guestB = Guest::factory()->create(['name' => 'Sort Bob', 'email' => 'a_sort@example.com']);

        $queryHelper = new GuestQuery;

        // Sort by name asc
        $results = $queryHelper->query(['sort' => 'name'])->get();
        $sortedNames = $results->pluck('name')->filter(fn ($name) => str_starts_with($name, 'Sort'))->values();
        expect($sortedNames[0])->toBe('Sort Alice')
            ->and($sortedNames[1])->toBe('Sort Bob');

        // Sort by name desc
        $results = $queryHelper->query(['sort' => '-name'])->get();
        $sortedNames = $results->pluck('name')->filter(fn ($name) => str_starts_with($name, 'Sort'))->values();
        expect($sortedNames[0])->toBe('Sort Bob')
            ->and($sortedNames[1])->toBe('Sort Alice');
    });

    it('filters by phone', function () {
        $guest1 = Guest::factory()->create(['phone' => '123 456 789']);
        $guest2 = Guest::factory()->create(['phone' => '987 654 321']);

        $queryHelper = new GuestQuery;

        // Filter with spaces
        $results = $queryHelper->query(['filter' => ['phone' => '123 456']])->get();
        expect($results->pluck('id'))->toContain($guest1->id)->not->toContain($guest2->id);

        // Filter without spaces
        $results = $queryHelper->query(['filter' => ['phone' => '123456']])->get();
        expect($results->pluck('id'))->toContain($guest1->id)->not->toContain($guest2->id);

        // Filter with blank value
        $results = $queryHelper->query(['filter' => ['phone' => '']])->get();
        expect($results->pluck('id'))->toContain($guest1->id, $guest2->id);
    });

    it('it filters by created_at range', function () {
        $guest1 = Guest::factory()->create(['created_at' => '2026-01-01 10:00:00']);
        $guest2 = Guest::factory()->create(['created_at' => '2026-01-05 10:00:00']);
        $guest3 = Guest::factory()->create(['created_at' => '2026-01-10 10:00:00']);

        $queryHelper = new GuestQuery;

        // From
        $results = $queryHelper->query(['filter' => ['created_at_from' => '2026-01-04']])->get();
        expect($results->pluck('id'))->toContain($guest2->id, $guest3->id)->not->toContain($guest1->id);

        // To
        $results = $queryHelper->query(['filter' => ['created_at_to' => '2026-01-06']])->get();
        expect($results->pluck('id'))->toContain($guest1->id, $guest2->id)->not->toContain($guest3->id);

        // Range
        $results = $queryHelper->query(['filter' => [
            'created_at_from' => '2026-01-04',
            'created_at_to' => '2026-01-06',
        ]])->get();
        expect($results->pluck('id'))->toContain($guest2->id)->not->toContain($guest1->id, $guest3->id);

        // Blank values
        $results = $queryHelper->query(['filter' => [
            'created_at_from' => '',
            'created_at_to' => '',
        ]])->get();
        expect($results->pluck('id'))->toContain($guest1->id, $guest2->id, $guest3->id);
    });
});
