<?php

use App\Models\Guest;
use App\Services\GuestService;

beforeEach(function () {
    $this->service = app(GuestService::class);
});

describe('GuestService - getGuestsByIds', function () {
    it('returns empty collection when no ids provided', function () {
        $result = $this->service->getGuestsByIds([]);
        expect($result)->toBeEmpty();
    });

    it('returns empty collection when ids are filtered out', function () {
        $result = $this->service->getGuestsByIds([0, null, false]);
        expect($result)->toBeEmpty();
    });

    it('returns guests by ids in sorted order including trashed', function () {
        $guest1 = Guest::factory()->create();
        $guest2 = Guest::factory()->create();
        $guest2->delete();
        
        $ids = [$guest2->id, $guest1->id];
        $result = $this->service->getGuestsByIds($ids);
        
        expect($result)->toHaveCount(2)
            ->and($result->pluck('id')->toArray())->toBe([min($ids), max($ids)]);
    });
});

describe('GuestService - store', function () {
    it('restores trashed guest if same details are provided', function () {
        $guest = Guest::factory()->create([
            'email' => 'trashed@example.com',
            'name' => 'Trashed Guest',
            'phone' => '123456789'
        ]);
        $guest->delete();

        $result = $this->service->store([
            'email' => 'trashed@example.com',
            'name' => 'Trashed Guest',
            'phone' => '123456789',
            'gdpr_agreement' => true
        ]);

        expect($result->isSuccess())->toBeTrue();
        $restoredGuest = $result->data;
        expect($restoredGuest->id)->toBe($guest->id)
            ->and($restoredGuest->trashed())->toBeFalse();
    });
});

describe('GuestService - restore', function () {
    it('fails to restore guest when not authorized', function () {
        $guest = Guest::factory()->create();
        $guest->delete();
        
        // No user acting
        $result = $this->service->restore($guest);
        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });
});
