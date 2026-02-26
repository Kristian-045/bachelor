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
    $this->sportField = SportField::factory()->create();
});

function updateData(array $overrides = []): array
{
    return array_merge(SportField::factory()->make()->toArray(), $overrides);
}

it('prevents guest from updating sport field', function () {
    $this->assertGuestDenied(fn() => $this->service->update(updateData(), $this->sportField));
});

it('prevents user without permission from updating sport field', function () {
    $this->assertUserDenied(fn() => $this->service->update(updateData(), $this->sportField));
});

it('fails validation when required field is missing', function (string $field) {
    actingAs($this->admin);

    $data = updateData();
    unset($data[$field]);

    expect(fn() => $this->service->update($data, $this->sportField))->toThrow(ValidationException::class);
})->with('sport-field required fields');

it('fails validation with invalid data', function (callable $overrides) {
    actingAs($this->admin);

    $data = updateData($overrides());

    expect(fn() => $this->service->update($data, $this->sportField))->toThrow(ValidationException::class);
})->with('sport-field invalid values');

it('updates sport field with valid data and permission', function () {
    Storage::fake('public');
    actingAs($this->admin);

    $data = updateData();
    $data['image'] = UploadedFile::fake()->image('sport-field.jpg');

    $result = $this->service->update($data, $this->sportField);

    $expected = collect($data)
        ->except(['opening_hours', 'contact_information', 'image'])
        ->toArray();

    expect($result->isSuccess())->toBeTrue()
        ->and($result->data)->toBeInstanceOf(SportField::class)
        ->and($result->data->toArray())->toMatchArray($expected);

    assertDatabaseHas('sport_fields', $expected);
    Storage::disk('public')->assertExists($result->data->image_url);
});

it('updates sport field without changing image', function () {
    actingAs($this->admin);

    $originalImageUrl = $this->sportField->image_url;
    $data = updateData();

    $result = $this->service->update($data, $this->sportField);

    expect($result->isSuccess())->toBeTrue()
        ->and($result->data->image_url)->toBe($originalImageUrl);
});

it('replaces old image when new image is uploaded', function () {
    Storage::fake('public');
    actingAs($this->admin);

    $data = updateData();
    $data['image'] = UploadedFile::fake()->image('new-sport-field.jpg');

    $result = $this->service->update($data, $this->sportField);

    expect($result->isSuccess())->toBeTrue();
    Storage::disk('public')->assertExists($result->data->image_url);
});
