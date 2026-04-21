<?php

use App\Models\Group;
use App\Services\GroupService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GroupService::class);
    $this->admin = $this->userWithPermissions('create_group_global');
});

describe('GroupService - store', function () {

    it('prevents guest from creating group', function () {
        $this->assertGuestDenied(fn() => $this->service->store(defaultGroupData()));
    });

    it('prevents user without permission from creating group', function () {
        $this->assertUserDenied(fn() => $this->service->store(defaultGroupData()));
    });

    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->admin);
        $data = defaultGroupData();
        unset($data[$field]);

        try {
            $this->service->store($data);
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
            return;
        }

        $this->fail('ValidationException was not thrown');
    })->with('group required fields');

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->admin);
        $data = defaultGroupData($overrides());

        try {
            $this->service->store($data);
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
            return;
        }

        $this->fail('ValidationException was not thrown');
    })->with('group invalid values');

    it('creates group with valid data and permission', function () {
        Storage::fake('public');
        actingAs($this->admin);

        $data = defaultGroupData();
        $data['image'] = UploadedFile::fake()->image('group.jpg');

        $result = $this->service->store($data);

        $expected = collect($data)
            ->except(['contact_information', 'image', 'created_at', 'updated_at', 'created_by'])
            ->toArray();

        expect($result->isSuccess())->toBeTrue()
            ->and($result->data)->toBeInstanceOf(Group::class)
            ->and($result->data->toArray())->toMatchArray($expected);

        assertDatabaseHas('groups', $expected);
        Storage::disk('public')->assertExists($result->data->image_url);
    });

    it('sets created_by to the authenticated user when creating group', function () {
        actingAs($this->admin);

        $result = $this->service->store(defaultGroupData());

        expect($result->isSuccess())->toBeTrue()
            ->and($result->data->created_by)->toBe($this->admin->id);

        assertDatabaseHas('groups', [
            'id' => $result->data->id,
            'created_by' => $this->admin->id,
        ]);
    });

    it('invalidates the cache after creating a group', function () {
        actingAs($this->admin);

        $before = $this->service->getAll();
        $this->service->store(defaultGroupData());
        $after = $this->service->getAll();

        expect($after->count())->toBe($before->count() + 1);
    });

    it('creates default roles for the group', function () {
        actingAs($this->admin);

        $group = $this->service->store(defaultGroupData())->data;

        $roles = $group->roles()->get();

        expect($roles)->toHaveCount(2)
            ->and($roles->pluck('name'))->toContain('Administrátor', 'Člen');

        assertDatabaseHas('roles', [
            'group_id' => $group->id,
            'name' => 'Administrátor',
            'default' => false,
        ]);

        assertDatabaseHas('roles', [
            'group_id' => $group->id,
            'name' => 'Člen',
            'default' => true,
        ]);
    });
});
