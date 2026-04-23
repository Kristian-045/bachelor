<?php

use App\Data\ReservationType;
use App\Models\User;
use App\Services\ReservationService;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(ReservationService::class);
});

describe('ReservationService - AllowedTypes', function () {
    it('returns only Normal type for guest', function () {
        $result = $this->service->allowedTypes();

        expect($result)->toHaveCount(1)
            ->and($result[0])->toBe(ReservationType::Normal);
    });

    it('returns only Normal type for user without special permissions', function () {
        actingAs(User::factory()->create());

        $result = $this->service->allowedTypes();

        expect($result)->toHaveCount(1)
            ->and($result[0])->toBe(ReservationType::Normal);
    });

    it('includes Capacity type for user with manage_capacity_reservation permission', function () {
        $user = $this->userWithPermissions('manage_capacity_reservation_group');
        actingAs($user);

        $result = $this->service->allowedTypes();

        expect($result)->toContain(ReservationType::Capacity);
    });

    it('includes Unavailability type for user with manage_unavailability permission', function () {
        $user = $this->userWithPermissions('manage_unavailability_global');
        actingAs($user);

        $result = $this->service->allowedTypes();

        expect($result)->toContain(ReservationType::Unavailability);
    });

    it('returns all types for admin with all permissions', function () {
        $user = $this->userWithPermissions([
            'manage_capacity_reservation_group',
            'manage_unavailability_global',
        ]);
        actingAs($user);

        $result = $this->service->allowedTypes();

        expect($result)->toHaveCount(count(ReservationType::cases()));
    });

    it('returns indexed array without gaps', function () {
        actingAs(User::factory()->create());

        $result = $this->service->allowedTypes();

        expect(array_is_list($result))->toBeTrue();
    });

    // allowedTypesForSelect
    it('returns array with value and label keys', function () {
        actingAs(User::factory()->create());

        $result = $this->service->allowedTypesForSelect();

        expect($result[0])->toHaveKeys(['value', 'label']);
    });

    it('uses type name as value', function () {
        actingAs(User::factory()->create());

        $result = $this->service->allowedTypesForSelect();

        expect($result[0]['value'])->toBe(ReservationType::Normal->name);
    });

    it('returns same count as allowedTypes', function () {
        $user = $this->userWithPermissions('manage_capacity_reservation_group');
        actingAs($user);

        expect($this->service->allowedTypesForSelect())
            ->toHaveCount(count($this->service->allowedTypes()));
    });
});
