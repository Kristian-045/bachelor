<?php

use App\Models\User;
use App\Services\UserService;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(UserService::class);
    $this->user = User::factory()->create(['email'=>'user@example.com']);
    $this->admin = $this->userWithPermissions('manage_user_global');
});

describe('UserService - update', function () {
    // Auth
    it('prevents unauthenticated user from updating profile', function () {
        $this->assertGuestDenied(fn() => $this->service->update($this->user, validUserData()));
    });

    it('allows user to update their own profile', function () {
        actingAs($this->user);

        $result = $this->service->update($this->user, validUserData());

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents user from updating another users profile', function () {
        $otherUser = User::factory()->create();

        $this->assertUserDenied(fn() => $this->service->update($this->user, validUserData()), $otherUser);
    });

    // Validation
    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->user);
        $data = validUserData();
        unset($data[$field]);

        try {
            $this->service->update($this->user, $data);
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
            return;
        }

        $this->fail('ValidationException was not thrown');
    })->with(['name', 'email']);

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->admin);

        try {
            $this->service->update($this->admin, validUserData($overrides()));
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
            return;
        }

        $this->fail('ValidationException was not thrown');
    })->with('user invalid values');

    it('allows update with the same email as the user being updated', function () {
        actingAs($this->user);

        $result = $this->service->update($this->user, validUserData([
            'email' => $this->user->email,
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    it('fails when email is already taken by another user', function () {
        $otherUser = User::factory()->create();
        actingAs($this->user);

        try {
            $this->service->update($this->user, validUserData([
                'email' => $otherUser->email,
            ]));
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('email');
            return;
        }

        $this->fail('ValidationException was not thrown');
    });

    // Persistence
    it('updates user data in the database', function () {
        actingAs($this->user);

        $this->service->update($this->user, validUserData([
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]));

        assertDatabaseHas('users', [
            'id' => $this->user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    });

    // Email verification
    it('clears email_verified_at when email is changed', function () {
        actingAs($this->user);

        $this->service->update($this->user, validUserData([
            'email' => 'newemail@example.com',
        ]));

        assertDatabaseHas('users', [
            'id' => $this->user->id,
            'email_verified_at' => null,
        ]);
    });

    it('keeps email_verified_at when email is unchanged', function () {
        actingAs($this->user);

        $this->service->update($this->user, validUserData([
            'email' => $this->user->email,
        ]));

        assertDatabaseHas('users', [
            'id' => $this->user->id,
            'email' => $this->user->email,
        ]);

        expect($this->user->fresh()->email_verified_at)->not->toBeNull();
    });
});
