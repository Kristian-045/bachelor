<?php

use App\Models\User;
use App\Services\UserService;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(UserService::class);
    $this->user = User::factory()->create();
    $this->admin = $this->userWithPermissions('manage_user_global');
});

describe('UserService - regenerateCalendarToken', function () {
    // Auth
    it('prevents unauthenticated user from regenerating token', function () {
        $this->assertGuestDenied(fn () => $this->service->regenerateCalendarToken($this->user));
    });

    it('allows user to regenerate their own token', function () {
        actingAs($this->user);

        $result = $this->service->regenerateCalendarToken($this->user);

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents admin from regenerating another users token', function () {
        $this->assertUserDenied(fn () => $this->service->regenerateCalendarToken($this->user), $this->admin);
    });

    // Persistence
    it('updates calendar token in the database', function () {
        actingAs($this->user);
        $oldToken = $this->user->calendar_token;

        $this->service->regenerateCalendarToken($this->user);

        $this->user->refresh();
        expect($this->user->calendar_token)->not->toBe($oldToken)
            ->and(strlen($this->user->calendar_token))->toBe(60);

        assertDatabaseHas('users', [
            'id' => $this->user->id,
            'calendar_token' => $this->user->calendar_token,
        ]);
    });
});
