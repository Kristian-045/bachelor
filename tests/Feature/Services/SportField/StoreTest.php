<?php

use App\Models\SportField;
use App\Services\SportFieldService;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

dataset('invalid field values', [
    'end time before start time' => [fn() => [
        'opening_hours' => [
            'start_time' => '18:00',
            'end_time' => '08:00',
        ]
    ]],
    'max duration less than min' => [fn() => [
        'min_booking_duration' => 120,
        'max_booking_duration' => 60
    ]],
    'negative hourly rate' => [fn() => ['hourly_rate' => -1]],
    'image too large' => [fn() => [
        'image' => UploadedFile::fake()->create('field.jpg', 5000)
    ]],
]);


beforeEach(function () {
    $this->admin = $this->userWithPermission('manage_sport_field_global');
});
function defaultData(array $overrides = []): array
{
    return array_merge(SportField::factory()->make()->toArray(), $overrides);
}

it('prevents guest from creating sport field', function () {
    $this->assertGuestDenied(fn() => SportFieldService::store(defaultData()));
});

it('prevents user without permission from creating sport field', function () {
    $this->assertUserDenied(fn() => SportFieldService::store(defaultData()));
});

it('fails validation when required field is missing', function (string $field) {
    actingAs($this->admin);

    $data = defaultData();
    unset($data[$field]);

    expect(fn() => SportFieldService::store($data))->toThrow(ValidationException::class);
})->with(['name', 'hourly_rate', 'min_booking_duration', 'max_booking_duration', 'opening_hours']);


it('fails validation with invalid data', function (callable $overrides) {
    actingAs($this->admin);

    $data = defaultData($overrides());

    expect(fn() => SportFieldService::store($data))->toThrow(ValidationException::class);
})->with('invalid field values');

it('creates sport field with valid data and permission', function () {
    Storage::fake('public');
    actingAs($this->userWithPermission('manage_sport_field_global'));

    $data = defaultData();
    $data['image'] = UploadedFile::fake()->image('sport-field.jpg');

    $result = SportFieldService::store($data);

    $expected = collect($data)
        ->except(['opening_hours', 'contact_information', 'image'])
        ->toArray();

    expect($result->isSuccess())->toBeTrue()
        ->and($result->data)->toBeInstanceOf(SportField::class)
        ->and($result->data->toArray())->toMatchArray($expected);

    assertDatabaseHas('sport_fields', $expected);
    Storage::disk('public')->assertExists($result->data->image_url);
});
