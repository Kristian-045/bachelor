<?php

use App\Models\Group;
use App\Models\User;
use App\Services\GroupService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(GroupService::class);
    $this->group = Group::factory()->create();
    $this->admin = $this->userWithPermissions('update_group_global');
});

describe('GroupService - update', function () {

    it('prevents guest from updating group', function () {
        Auth::logout();
        $result = $this->service->update($this->group, defaultGroupData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('prevents user without permission from updating group', function () {
        actingAs(User::factory()->create());
        $result = $this->service->update($this->group, defaultGroupData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->admin);
        $data = defaultGroupData();
        unset($data[$field]);

        try {
            $this->service->update($this->group, $data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey($field);
        }
    })->with('group required fields');

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->admin);
        $data = defaultGroupData($overrides());

        try {
            $this->service->update($this->group, $data);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->not->toBeEmpty();
        }
    })->with('group invalid values');

    it('updates group with valid data and permission', function () {
        Storage::fake('public');
        actingAs($this->admin);

        $data = defaultGroupData();
        $data['image'] = UploadedFile::fake()->image('group-updated.jpg');

        $result = $this->service->update($this->group, $data);

        $expected = collect($data)
            ->except(['contact_information', 'image', 'created_at', 'updated_at'])
            ->toArray();

        expect($result->isSuccess())->toBeTrue()
            ->and($result->data)->toBeInstanceOf(Group::class)
            ->and($result->data->toArray())->toMatchArray($expected);

        assertDatabaseHas('groups', array_merge(['id' => $this->group->id], $expected));
        Storage::disk('public')->assertExists($result->data->image_url);
    });

    it('does not change created_by when updating group', function () {
        actingAs($this->admin);

        $originalCreatedBy = $this->group->created_by;
        $result = $this->service->update($this->group, defaultGroupData(['created_by' => 9999]));

        expect($result->isSuccess())->toBeTrue()
            ->and($result->data->created_by)->toBe($originalCreatedBy);

        assertDatabaseHas('groups', [
            'id' => $this->group->id,
            'created_by' => $originalCreatedBy,
        ]);
    });

    it('allows update with the same name as the group being updated', function () {
        actingAs($this->admin);

        $data = defaultGroupData(['name' => $this->group->name]);

        $result = $this->service->update($this->group, $data);

        expect($result->isSuccess())->toBeTrue();
    });

    it('fails validation when name is already taken by another group', function () {
        actingAs($this->admin);

        $otherGroup = Group::factory()->create();
        $data = defaultGroupData(['name' => $otherGroup->name]);

        expect(fn() => $this->service->update($this->group, $data))->toThrow(ValidationException::class);
    });

    it('invalidates the cache after updating a group', function () {
        actingAs($this->admin);
        $group = Group::factory()->create();

        $this->service->getAll();
        $this->service->update($group, defaultGroupData(['name' => 'Updated Name']));

        expect($this->service->getAll()->firstWhere('id', $group->id)->name)
            ->toBe('Updated Name');
    });
});
