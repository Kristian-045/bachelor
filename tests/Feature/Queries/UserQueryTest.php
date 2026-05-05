<?php

use App\Models\User;
use App\Queries\UserQuery;

beforeEach(function () {
    $this->admin = User::factory()->create(['name' => 'Admin User', 'email' => 'admin@example.com']);
});

describe('UserQuery', function () {
    it('filters by name', function () {
        $user1 = User::factory()->create(['name' => 'Alice Doe']);
        $user2 = User::factory()->create(['name' => 'Bob Smith']);

        $queryHelper = new UserQuery;

        $results = $queryHelper->query(['filter' => ['name' => 'Alice']])->get();
        expect($results->pluck('id'))->toContain($user1->id)->not->toContain($user2->id);
    });

    it('filters by email', function () {
        $user1 = User::factory()->create(['email' => 'alice@gmail.com']);
        $user2 = User::factory()->create(['email' => 'bob@yahoo.com']);

        $queryHelper = new UserQuery;

        $results = $queryHelper->query(['filter' => ['email' => 'alice@gmail.com']])->get();
        expect($results->pluck('id'))->toContain($user1->id)->not->toContain($user2->id);
    });

    it('filters by phone', function () {
        $user1 = User::factory()->create(['phone' => '123 456 789']);
        $user2 = User::factory()->create(['phone' => '987 654 321']);

        $queryHelper = new UserQuery;

        // Test with spaces
        $results = $queryHelper->query(['filter' => ['phone' => '123 456']])->get();
        expect($results->pluck('id'))->toContain($user1->id)->not->toContain($user2->id);

        // Test without spaces (it should still match)
        $results = $queryHelper->query(['filter' => ['phone' => '123456']])->get();
        expect($results->pluck('id'))->toContain($user1->id)->not->toContain($user2->id);
    });

    it('filters by verified status', function () {
        $verifiedUser = User::factory()->create(['email_verified_at' => now()]);
        $unverifiedUser = User::factory()->create(['email_verified_at' => null]);

        $queryHelper = new UserQuery;

        $results = $queryHelper->query(['filter' => ['verified' => 'yes']])->get();
        expect($results->pluck('id'))->toContain($verifiedUser->id)->not->toContain($unverifiedUser->id);

        $results = $queryHelper->query(['filter' => ['verified' => 'no']])->get();
        expect($results->pluck('id'))->toContain($unverifiedUser->id)->not->toContain($verifiedUser->id);
    });

    it('filters by trashed status', function () {
        $activeUser = User::factory()->create();
        $deactivatedUser = User::factory()->create(['deleted_at' => now()]);

        $queryHelper = new UserQuery;

        // Default (only active)
        $results = $queryHelper->query([])->get();
        expect($results->pluck('id'))->toContain($activeUser->id)->not->toContain($deactivatedUser->id);

        // With trashed
        $results = $queryHelper->query(['filter' => ['trashed' => 'with']])->get();
        expect($results->pluck('id'))->toContain($activeUser->id, $deactivatedUser->id);

        // Only trashed
        $results = $queryHelper->query(['filter' => ['trashed' => 'only']])->get();
        expect($results->pluck('id'))->toContain($deactivatedUser->id)->not->toContain($activeUser->id);
    });

    it('filters by joined at date range', function () {
        $user1 = User::factory()->create(['created_at' => '2026-01-01 10:00:00']);
        $user2 = User::factory()->create(['created_at' => '2026-01-15 10:00:00']);
        $user3 = User::factory()->create(['created_at' => '2026-01-30 10:00:00']);

        $queryHelper = new UserQuery;

        $results = $queryHelper->query(['filter' => [
            'created_at_from' => '2026-01-10',
            'created_at_to' => '2026-01-20',
        ]])->get();

        expect($results->pluck('id'))->toContain($user2->id)->not->toContain($user1->id, $user3->id);
    });

    it('sorts users', function () {
        $userA = User::factory()->create(['name' => 'Sort Alice', 'email' => 'z_sort@example.com']);
        $userB = User::factory()->create(['name' => 'Sort Bob', 'email' => 'a_sort@example.com']);

        $queryHelper = new UserQuery;

        // Sort by name asc
        $results = $queryHelper->query(['sort' => 'name'])->get();
        // Use find to get the users in the result set to be sure we are looking at the right ones
        $sortedNames = $results->pluck('name')->filter(fn ($name) => str_starts_with($name, 'Sort'))->values();
        expect($sortedNames[0])->toBe('Sort Alice')
            ->and($sortedNames[1])->toBe('Sort Bob');

        // Sort by name desc
        $results = $queryHelper->query(['sort' => '-name'])->get();
        $sortedNames = $results->pluck('name')->filter(fn ($name) => str_starts_with($name, 'Sort'))->values();
        expect($sortedNames[0])->toBe('Sort Bob')
            ->and($sortedNames[1])->toBe('Sort Alice');

        // Sort by email asc
        $results = $queryHelper->query(['sort' => 'email'])->get();
        $sortedEmails = $results->pluck('email')->filter(fn ($email) => str_contains($email, '_sort'))->values();
        expect($sortedEmails[0])->toBe('a_sort@example.com')
            ->and($sortedEmails[1])->toBe('z_sort@example.com');
    });
});
