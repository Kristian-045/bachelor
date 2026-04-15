<?php

use App\Models\Guest;
use App\Services\GuestService;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(GuestService::class);
    $this->admin = $this->userWithPermissions('manage_guest_global');
});

describe('GuestService - destroy', function () {
    it('prevents guest from deleting', function () {
        $guest = Guest::factory()->create();
        $this->assertGuestDenied(fn() => $this->service->destroy($guest));
    });

    it('prevents user without permission from deleting guest', function () {
        $guest = Guest::factory()->create();
        $this->assertUserDenied(fn() => $this->service->destroy($guest));
    });

    it('deletes guest with permission', function () {
        actingAs($this->admin);
        $guest = Guest::factory()->create();

        $result = $this->service->destroy($guest);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('guests', ['id' => $guest->id]);
    });
});
