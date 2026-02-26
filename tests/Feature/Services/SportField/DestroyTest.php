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

it('prevents guest from deleting sport field', function () {
    $this->assertGuestDenied(fn() => $this->service->destroy($this->sportField));
});

it('prevents user without permission from deleting sport field', function () {
    $this->assertUserDenied(fn() => $this->service->destroy($this->sportField));
});

it('deletes sport field with valid permission', function () {
    actingAs($this->admin);

    $result = $this->service->destroy($this->sportField);

    expect($result->isSuccess())->toBeTrue();

    assertDatabaseMissing('sport_fields', ['id' => $this->sportField->id]);
});
