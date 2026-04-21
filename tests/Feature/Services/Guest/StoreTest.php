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

        try {
            $this->service->store($data);
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
            return;
        }

        $this->fail('ValidationException was not thrown');
    })->with('guest required fields');

    it('fails validation with invalid guest data', function (callable $overrides) {
        $data = defaultGuestData($overrides());

        try {
            $this->service->store($data);
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
            return;
        }

        $this->fail('ValidationException was not thrown');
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

    it('reuses existing guest when exact details match', function () {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789',
            'gdpr_agreement' => true,
        ];

        $first = $this->service->store($data);
        $second = $this->service->store($data);

        expect($first->data->id)->toBe($second->data->id);
        expect(Guest::count())->toBe(1);
    });

    it('creates new guest when details differ', function () {
        $data1 = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '111111111',
            'gdpr_agreement' => true,
        ];
        $data2 = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '222222222',
            'gdpr_agreement' => true,
        ];

        $first = $this->service->store($data1);
        $second = $this->service->store($data2);

        expect($first->data->id)->not->toBe($second->data->id);
        expect(Guest::count())->toBe(2);
    });

    it('restores soft-deleted guest when details match', function () {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789',
            'gdpr_agreement' => true,
        ];

        $guest = Guest::create($data);
        $guest->delete();

        expect($guest->trashed())->toBeTrue();

        $result = $this->service->store($data);

        expect($result->isSuccess())->toBeTrue();
        expect($result->data->id)->toBe($guest->id);
        expect($result->data->trashed())->toBeFalse();
        expect(Guest::count())->toBe(1);
    });
});
