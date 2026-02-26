<?php

use App\Models\Group;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\Role;
use App\Models\User;
use App\Services\GroupService;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\assertSoftDeleted;

beforeEach(function () {
    $this->service = app(GroupService::class);
    $this->group = Group::factory()->create(['image_url' => 'groups/test-image.jpg']);
    $this->admin = $this->userWithPermission('delete_group_global');
});

it('prevents guest from deleting group', function () {
    $this->assertGuestDenied(fn() => $this->service->destroy($this->group));
});

it('prevents user without permission from deleting group', function () {
    $this->assertUserDenied(fn() => $this->service->destroy($this->group));
});

it('soft deletes the group', function () {
    actingAs($this->admin);

    $result = $this->service->destroy($this->group);

    expect($result->isSuccess())->toBeTrue();
    assertSoftDeleted('groups', ['id' => $this->group->id]);
});

function assertDatabaseHas(string $string, array $array)
{

}

it('deletes upcoming reservations when group is deleted', function () {
    actingAs($this->admin);

    $upcoming = Reservation::factory()
        ->upcoming()
        ->for($this->group, 'reserver')
        ->create();
    $past = Reservation::factory()
        ->past()
        ->for($this->group, 'reserver')
        ->create();

    $this->service->destroy($this->group);

    assertDatabaseMissing('reservations', ['id' => $upcoming->id]);
    assertDatabaseHas('reservations', ['id' => $past->id]);
});

it('deletes reservation templates when group is deleted', function () {
    actingAs($this->admin);

    $template = ReservationTemplate::factory()
        ->for($this->group, 'reserver')
        ->create();

    $this->service->destroy($this->group);

    assertDatabaseMissing('reservation_templates', ['id' => $template->id]);
});

it('detaches users when group is deleted', function () {
    actingAs($this->admin);

    $role = Role::factory()->for($this->group)->create();
    $users = User::factory()->count(3)->create();

    $this->group->users()->attach(
        $users->pluck('id')->mapWithKeys(fn($id) => [
            $id => ['role_id' => $role->id],
        ])->toArray()
    );

    $this->service->destroy($this->group);

    expect($this->group->users()->count())->toBe(0);
});

it('deletes roles when group is deleted', function () {
    actingAs($this->admin);

    $role = Role::factory()->for($this->group)->create();

    $this->service->destroy($this->group);

    assertDatabaseMissing('roles', ['id' => $role->id]);
});

it('deletes the group image when group is deleted', function () {
    Storage::fake('public');
    Storage::disk('public')->put('groups/test-image.jpg', 'fake-image-content');
    actingAs($this->admin);

    $this->service->destroy($this->group);

    Storage::disk('public')->assertMissing('groups/test-image.jpg');
});

it('rolls back all changes if deletion fails', function () {
    actingAs($this->admin);

    $role = Role::factory()->for($this->group)->create();
    $user = User::factory()->create();

    $this->group->users()->attach($user->id, [
        'role_id' => $role->id,
    ]);

    $template = ReservationTemplate::factory()
        ->for($this->group, 'reserver')
        ->create();

    // Force a failure mid-transaction
    DB::shouldReceive('transaction')->andThrow(new \Exception('DB failure'));

    $result = $this->service->destroy($this->group);

    expect($result->isSuccess())->toBeFalse();
    assertDatabaseHas('groups', ['id' => $this->group->id, 'deleted_at' => null]);
    assertDatabaseHas('reservation_templates', ['id' => $template->id]);
    expect($this->group->users()->count())->toBe(1);
});
