<?php

use App\Form\Helpers\ReserverOption;
use App\Models\User;
use App\Models\Group;
use App\Models\Guest;

describe('ReserverOption', function () {
    it('correctly formats User to select array', function () {
        $option = new ReserverOption(123, User::class, 'John Doe');
        
        expect($option->toSelectArray())->toBe([
            'id' => 'User:123',
            'name' => 'John Doe',
        ]);
    });

    it('correctly formats Group to select array', function () {
        $option = new ReserverOption(456, Group::class, 'Football Club');
        
        expect($option->toSelectArray())->toBe([
            'id' => 'Group:456',
            'name' => 'Football Club',
        ]);
    });

    it('correctly formats Guest to select array', function () {
        $option = new ReserverOption(789, Guest::class, 'Jane Guest');
        
        expect($option->toSelectArray())->toBe([
            'id' => 'Guest:789',
            'name' => 'Jane Guest',
        ]);
    });

    it('correctly decodes valid encoded strings', function (string $encoded, array $expected) {
        expect(ReserverOption::decode($encoded))->toBe($expected);
    })->with([
        ['User:1', ['id' => 1, 'type' => User::class]],
        ['Group:42', ['id' => 42, 'type' => Group::class]],
        ['Guest:999', ['id' => 999, 'type' => Guest::class]],
    ]);

    it('returns null for invalid encoded strings', function (?string $encoded) {
        expect(ReserverOption::decode($encoded ?? ''))->toBeNull();
    })->with([
        'missing separator' => 'User123',
        'non-numeric id' => 'User:abc',
        'invalid type' => 'Invalid:123',
        'non-existent class' => 'NonExistent\Class:123',
        'empty string' => '',
        'null' => null,
    ]);
});
