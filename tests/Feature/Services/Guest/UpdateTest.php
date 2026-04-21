<?php

use App\Models\Guest;
use App\Services\GuestService;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GuestService::class);
    $this->admin = $this->userWithPermissions('manage_guest_global');
});

describe('GuestService - store', function () {
    it('prevents guest from updating', function () {
        $guest = Guest::factory()->create();
        $this->assertGuestDenied(fn() => $this->service->update($guest, defaultGuestData()));
    });

    it('prevents user without permission from updating guest', function () {
        $guest = Guest::factory()->create();
        $this->assertUserDenied(fn() => $this->service->update($guest, defaultGuestData()));
    });

    it('fails validation when required field is missing on update', function (string $field) {
        actingAs($this->admin);
        $guest = Guest::factory()->create();
        $data = defaultGuestData();
        unset($data[$field]);

        try {
            $this->service->update($guest, $data);
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
            return;
        }

        $this->fail('ValidationException was not thrown');
    })->with('guest required fields');

    it('updates guest with valid data', function () {
        actingAs($this->admin);
        $guest = Guest::factory()->create();
        $data = defaultGuestData();

        $result = $this->service->update($guest, $data);

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseHas('guests', [
            'id' => $guest->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);
    });
});
