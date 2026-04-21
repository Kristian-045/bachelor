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

describe('SportFieldService - update', function () {

    it('prevents guest from updating sport field', function () {
        $this->assertGuestDenied(fn() => $this->service->update(defaultSportFieldData(), $this->sportField));
    });

    it('prevents user without permission from updating sport field', function () {
        $this->assertUserDenied(fn() => $this->service->update(defaultSportFieldData(), $this->sportField));
    });

    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->admin);

        $data = defaultSportFieldData();
        unset($data[$field]);

        try {
            $this->service->update($data, $this->sportField);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
        }
    })->with('sport-field required fields');

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->admin);

        $data = defaultSportFieldData($overrides());

        try {
            $this->service->update($data, $this->sportField);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
        }
    })->with('sport-field invalid values');

    it('updates sport field with valid data and permission', function () {
        Storage::fake('public');
        actingAs($this->admin);

        $data = defaultSportFieldData();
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
        $data = defaultSportFieldData();

        $result = $this->service->update($data, $this->sportField);

        expect($result->isSuccess())->toBeTrue()
            ->and($result->data->image_url)->toBe($originalImageUrl);
    });

    it('replaces old image when new image is uploaded', function () {
        Storage::fake('public');
        actingAs($this->admin);

        $data = defaultSportFieldData();
        $data['image'] = UploadedFile::fake()->image('new-sport-field.jpg');

        $result = $this->service->update($data, $this->sportField);

        expect($result->isSuccess())->toBeTrue();
        Storage::disk('public')->assertExists($result->data->image_url);
    });

    it('invalidates the cache after updating a sport field', function () {
        actingAs($this->admin);
        $sportField = SportField::factory()->create();

        $this->service->getAll();
        $this->service->update(defaultSportFieldData(['name' => 'Updated Name']), $sportField);

        expect($this->service->getAll()->firstWhere('id', $sportField->id)->name)
            ->toBe('Updated Name');
    });

    it('returns warning when updating opening hours conflicts with existing reservations', function () {
        actingAs($this->admin);

        $tomorrow = now()->addDay()->setTime(10, 0, 0);
        $reservation = \App\Models\Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $tomorrow,
            'end_time' => $tomorrow->copy()->addHour(),
        ]);

        $dayOfWeek = $tomorrow->dayOfWeek;
        $newOpeningHours = $this->sportField->opening_hours;
        $newOpeningHours[$dayOfWeek] = [
            'open' => '12:00',
            'close' => '15:00',
            'closed' => false
        ];

        $data = defaultSportFieldData(['opening_hours' => $newOpeningHours]);
        $result = $this->service->update($data, $this->sportField);

        expect($result->isWarning())->toBeTrue()
            ->and($result->data)->toContain($reservation->id);
    });

    it('returns warning when day is closed but has reservations', function () {
        actingAs($this->admin);

        $tomorrow = now()->addDay()->setTime(10, 0, 0);
        $reservation = \App\Models\Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $tomorrow,
            'end_time' => $tomorrow->copy()->addHour(),
        ]);

        $dayOfWeek = $tomorrow->dayOfWeek;
        $newOpeningHours = $this->sportField->opening_hours;
        $newOpeningHours[$dayOfWeek]['closed'] = true;

        $data = defaultSportFieldData(['opening_hours' => $newOpeningHours]);
        $result = $this->service->update($data, $this->sportField);

        expect($result->isWarning())->toBeTrue()
            ->and($result->data)->toContain($reservation->id);
    });

    it('forces update even with conflicts when force flag is true', function () {
        actingAs($this->admin);

        $tomorrow = now()->addDay()->setTime(10, 0, 0);
        \App\Models\Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $tomorrow,
            'end_time' => $tomorrow->copy()->addHour(),
        ]);

        $dayOfWeek = $tomorrow->dayOfWeek;
        $newOpeningHours = $this->sportField->opening_hours;
        $newOpeningHours[$dayOfWeek]['closed'] = true;

        $data = defaultSportFieldData(['opening_hours' => $newOpeningHours]);
        $result = $this->service->update($data, $this->sportField, force: true);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseHas('sport_fields', [
            'id' => $this->sportField->id,
            'opening_hours' => json_encode($newOpeningHours)
        ]);
    });
});
