<?php

use App\Models\SportField;
use App\Services\SportFieldService;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(SportFieldService::class);
    $this->admin = $this->userWithPermissions('manage_sport_field_global');
});

function defaultData(array $overrides = []): array
{
    return array_merge(SportField::factory()->make()->toArray(), $overrides);
}

it('prevents guest from creating sport field', function () {
    $this->assertGuestDenied(fn() => $this->service->store(defaultData()));
});

it('prevents user without permission from creating sport field', function () {
    $this->assertUserDenied(fn() => $this->service->store(defaultData()));
});

it('fails validation when required field is missing', function (string $field) {
    actingAs($this->admin);

    $data = defaultData();
    unset($data[$field]);

    expect(fn() => $this->service->store($data))->toThrow(ValidationException::class);
})->with('sport-field required fields');


it('fails validation with invalid data', function (callable $overrides) {
    actingAs($this->admin);

    $data = defaultData($overrides());

    expect(fn() => $this->service->store($data))->toThrow(ValidationException::class);
})->with('sport-field invalid values');

it('creates sport field with valid data and permission', function () {
    Storage::fake('public');
    actingAs($this->userWithPermissions('manage_sport_field_global'));

    $data = defaultData();
    $data['image'] = UploadedFile::fake()->image('sport-field.jpg');

    $result = $this->service->store($data);

    $expected = collect($data)
        ->except(['opening_hours', 'contact_information', 'image'])
        ->toArray();

    expect($result->isSuccess())->toBeTrue()
        ->and($result->data)->toBeInstanceOf(SportField::class)
        ->and($result->data->toArray())->toMatchArray($expected);

    assertDatabaseHas('sport_fields', $expected);
    Storage::disk('public')->assertExists($result->data->image_url);
});
