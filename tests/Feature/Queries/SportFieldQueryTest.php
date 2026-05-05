<?php

use App\Models\SportField;
use App\Models\User;
use App\Queries\SportFieldQuery;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = User::factory()->create();
    actingAs($this->admin);
});

describe('SportFieldQuery', function () {
    it('filters by name', function () {
        $field1 = SportField::factory()->create(['name' => 'Tennis Court']);
        $field2 = SportField::factory()->create(['name' => 'Football Pitch']);

        $queryHelper = new SportFieldQuery;

        $results = $queryHelper->query(['filter' => ['name' => 'Tennis']])->get();
        expect($results->pluck('id'))->toContain($field1->id)->not->toContain($field2->id);
    });

    it('sorts sport fields', function () {
        $fieldA = SportField::factory()->create(['name' => 'Sort Alpha', 'capacity' => 10, 'hourly_rate' => 50]);
        $fieldB = SportField::factory()->create(['name' => 'Sort Beta', 'capacity' => 5, 'hourly_rate' => 100]);

        $queryHelper = new SportFieldQuery;

        // Sort by name asc
        $results = $queryHelper->query(['sort' => 'name'])->get();
        $sortedNames = $results->pluck('name')->filter(fn ($name) => str_starts_with($name, 'Sort'))->values();
        expect($sortedNames[0])->toBe('Sort Alpha')
            ->and($sortedNames[1])->toBe('Sort Beta');

        // Sort by capacity asc
        $results = $queryHelper->query(['sort' => 'capacity'])->get();
        $sortedIds = $results->pluck('id')->intersect([$fieldA->id, $fieldB->id])->values();
        expect($sortedIds[0])->toBe($fieldB->id) // capacity 5
            ->and($sortedIds[1])->toBe($fieldA->id); // capacity 10

        // Sort by hourly_rate desc
        $results = $queryHelper->query(['sort' => '-hourly_rate'])->get();
        $sortedIds = $results->pluck('id')->intersect([$fieldA->id, $fieldB->id])->values();
        expect($sortedIds[0])->toBe($fieldB->id) // rate 100
            ->and($sortedIds[1])->toBe($fieldA->id); // rate 50
    });
});
