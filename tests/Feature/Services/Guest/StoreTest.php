<?php

use App\Models\Guest;
use App\Services\GuestService;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GuestService::class);
    $this->admin = $this->userWithPermissions('manage_guest_global');
});

describe('GuestService - store', function () {
    it('fails validation when required guest field is missing', function (string $field) {
        $data = defaultGuestData();
        unset($data[$field]);
        expect(fn() => $this->service->store($data))->toThrow(ValidationException::class);
    })->with('guest required fields');

    it('fails validation with invalid guest data', function (callable $overrides) {
        $data = defaultGuestData($overrides());
        expect(fn() => $this->service->store($data))->toThrow(ValidationException::class);
    })->with('guest invalid values');

    it('creates guest with valid data', function () {
        $data = defaultGuestData();

        $result = $this->service->store($data);

        expect($result->isSuccess())->toBeTrue()
            ->and($result->data)->toBeInstanceOf(Guest::class);

        assertDatabaseHas('guests', [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);
    });

    it('does not require authentication to create a guest', function () {
        $result = $this->service->store(defaultGuestData());

        expect($result->isSuccess())->toBeTrue();
    });
});
