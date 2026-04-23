<?php

use App\Models\SportField;
use App\Services\SportFieldService;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(SportFieldService::class);
    $this->admin = $this->userWithPermissions('manage_sport_field_global');
    $this->sportField = SportField::factory()->create();
});

describe('SportFieldService - destroy', function () {

    it('prevents guest from deleting sport field', function () {
        $this->assertGuestDenied(fn () => $this->service->destroy($this->sportField));
    });

    it('prevents user without permission from deleting sport field', function () {
        $this->assertUserDenied(fn () => $this->service->destroy($this->sportField));
    });

    it('deletes sport field with valid permission', function () {
        actingAs($this->admin);

        $result = $this->service->destroy($this->sportField);

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseMissing('sport_fields', ['id' => $this->sportField->id]);
    });

    it('invalidates the cache after deleting a sport field', function () {
        actingAs($this->admin);
        $sportField = SportField::factory()->create();

        $before = $this->service->getAll();
        $this->service->destroy($sportField);
        $after = $this->service->getAll();

        expect($after->count())->toBe($before->count() - 1);
    });
});
