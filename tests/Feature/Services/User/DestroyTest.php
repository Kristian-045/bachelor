<?php

use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\User;
use App\Services\UserService;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\assertSoftDeleted;

beforeEach(function () {
    $this->service = app(UserService::class);
    $this->user = User::factory()->create();
    $this->admin = $this->userWithPermissions('manage_user_global');
});

describe('UserService - destroy', function () {
    // Auth
    it('prevents unauthenticated user from deleting account', function () {
        $result = $this->service->destroy($this->user);

        expect($result->isError())->toBeTrue();
    });

    it('allows user to delete their own account', function () {
        actingAs($this->user);

        $result = $this->service->destroy($this->user);

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents user from deleting another users account', function () {
        $otherUser = User::factory()->create();
        actingAs($otherUser);

        $result = $this->service->destroy($this->user);

        expect($result->isError())->toBeTrue();
    });

    it('allows admin to delete any user', function () {
        actingAs($this->admin);

        $result = $this->service->destroy($this->user);

        expect($result->isSuccess())->toBeTrue();
    });

    // Persistence
    it('soft deletes the user', function () {
        actingAs($this->user);

        $this->service->destroy($this->user);

        assertSoftDeleted('users', ['id' => $this->user->id]);
    });

    it('keeps email unchanged on deletion', function () {
        actingAs($this->user);
        $originalEmail = $this->user->email;

        $this->service->destroy($this->user);

        assertDatabaseHas('users', [
            'id' => $this->user->id,
            'email' => $originalEmail,
        ]);
    });

    it('deletes upcoming reservations on deletion', function () {
        actingAs($this->user);

        $upcoming = Reservation::factory()->upcoming()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]);
        $past = Reservation::factory()->past()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]);

        $this->service->destroy($this->user);

        assertDatabaseMissing('reservations', ['id' => $upcoming->id]);
        assertDatabaseHas('reservations', ['id' => $past->id]);
    });

    it('deletes reservation templates on deletion', function () {
        actingAs($this->user);

        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]);

        $this->service->destroy($this->user);

        assertDatabaseMissing('reservation_templates', ['id' => $template->id]);
    });

    it('detaches user from all groups on deletion', function () {
        actingAs($this->user);

        $this->user->groups()->attach(
            $this->user->groups()->pluck('groups.id')->toArray()
        );

        $this->service->destroy($this->user);

        expect($this->user->groups()->count())->toBe(0);
    });

    it('logs out the user on deletion', function () {
        actingAs($this->user);

        $this->service->destroy($this->user);

        expect(auth()->check())->toBeFalse();
    });

    it('rolls back all changes if deletion fails mid transaction', function () {
        actingAs($this->user);

        $upcoming = Reservation::factory()->upcoming()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]);

        $mock = Mockery::mock($this->user)->makePartial();
        $mock->shouldReceive('delete')->andThrow(new \Exception('DB failure'));

        $result = $this->service->destroy($mock);

        expect($result->isSuccess())->toBeFalse();
        assertDatabaseHas('users', ['id' => $this->user->id, 'deleted_at' => null]);
        assertDatabaseHas('reservations', ['id' => $upcoming->id]);
    });
});
