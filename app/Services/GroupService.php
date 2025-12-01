<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class GroupService extends BaseService
{
    public static function create(array $data): ActionResult
    {
        if (Gate::denies('create', Group::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($data) {
                $data['image_url'] = ImageService::saveImage($data, null, 'group');
                return Group::create($data);
            },
            static fn($group) => [
                'message' => __('toast.group_created_successfully'),
                'redirect' => route('group.view', $group->id),
            ],
            __('toast.failed_to_create_group')
        );
    }

    public static function update(Group $group, array $data): ActionResult
    {
        if (Gate::denies('update', $group)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($group, $data) {
                $data['image_url'] = ImageService::saveImage($data, $group, 'group');
                $group->update($data);
            },
            [
                'message' => __('toast.group_updated_successfully'),
                'redirect' => route('group.view', $group->id),
            ],
            __('toast.failed_to_update_group')
        );
    }

    public static function delete(Group $group): ActionResult
    {
        if (Gate::denies('delete', $group)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($group) {
                DB::transaction(function () use ($group) {
                    $group->reservations()->upcoming()->delete();
                    //todo add recurring reservation when they are done
                    $group->users()->detach();
                    $group->roles()->delete();
                    $group->delete();
                });
                ImageService::deleteImage($group);
            },
            [
                'message' => __('toast.group_deleted_successfully'),
                'redirect' => route('group.view-all'),
            ],
            __('toast.failed_to_delete_group')
        );
    }
}
