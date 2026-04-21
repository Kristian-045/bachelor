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

describe('SportFieldService - store', function () {

    it('prevents guest from creating sport field', function () {
        $this->assertGuestDenied(fn() => $this->service->store(defaultSportFieldData()));
    });

    it('prevents user without permission from creating sport field', function () {
        $this->assertUserDenied(fn() => $this->service->store(defaultSportFieldData()));
    });

    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->admin);

        $data = defaultSportFieldData();
        unset($data[$field]);

        try {
            $this->service->store($data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
        }
    })->with('sport-field required fields');


    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->admin);

        $data = defaultSportFieldData($overrides());

        try {
            $this->service->store($data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
        }
    })->with('sport-field invalid values');

    it('creates sport field with valid data and permission', function () {
        Storage::fake('public');
        actingAs($this->userWithPermissions('manage_sport_field_global'));

        $data = defaultSportFieldData();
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

    it('invalidates the cache after creating a sport field', function () {
        actingAs($this->admin);

        $before = $this->service->getAll();
        $this->service->store(defaultSportFieldData());
        $after = $this->service->getAll();

        expect($after->count())->toBe($before->count() + 1);
    });
});
