<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Group;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class GroupService extends BaseService
{
    public static function create(array $data, ?TemporaryUploadedFile $image): ActionResult
    {
        if (Gate::denies('create', Group::class)) {
            return ActionResult::error(self::$unauthorizedMessage);
        }

        return self::tryAction(
            static function () use ($data, $image) {
                if ($image) {
                    $data['image_url'] = $image->store('groups', 'public');
                }

                return Group::create($data);
            },
            static fn ($group) => [
                'message' => __('Group created successfully'),
                'redirect' => route('group.view', $group->id),
            ],
            __('Failed to create group')
        );
    }

    public static function update(Group $group, array $data, ?TemporaryUploadedFile $image): ActionResult
    {
        if (Gate::denies('update', $group)) {
            return ActionResult::error(self::$unauthorizedMessage);
        }

        return self::tryAction(
            static function () use ($group, $data, $image) {
                if ($image) {
                    if ($group->image_url) {
                        Storage::disk('public')->delete($group->image_url);
                    }
                    $data['image_url'] = $image->store('groups', 'public');
                }
                $group->update($data);
            },
            [
                'message' => __('Group updated successfully'),
                'redirect' => route('group.view', $group->id),
            ],
            __('Failed to update group')
        );
    }
}
