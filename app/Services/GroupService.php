<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\GroupRequest;
use App\Models\Group;
use App\Models\User;
use App\Services\Traits\HasServiceCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class GroupService extends BaseService
{
    use HasServiceCache;

    public function getAll()
    {
        return $this->remember('group.all', fn () => Group::all());
    }

    public function getGroupsByIds(array $ids): Collection
    {
        $ids = array_unique(array_filter($ids));
        if (empty($ids)) {
            return new Collection;
        }

        sort($ids);
        $key = 'group.ids.'.implode(',', $ids);

        return $this->remember($key, fn () => Group::whereIn('id', $ids)->get());
    }

    public function getGroupsForUser(User $user): Collection
    {
        return $this->remember('user.'.$user->id.'.groups', fn () => $user->groups()->get());
    }

    public function store(array $data): ActionResult
    {
        if (Gate::denies('create', Group::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $data = self::validateWithRequest($data, new GroupRequest);

        return self::tryTransactionalAction(
            function () use ($data) {
                $data['image_url'] = ImageService::saveImage($data, null, 'group');
                unset($data['image']);
                $data['created_by'] = auth()->id();
                $group = Group::create($data);
                app(RoleService::class)->createDefaultRolesForGroup($group);
                $this->forget('group.all');

                return $group;
            },
            __('toast.group_created_successfully'),
            __('toast.failed_to_create_group')
        );
    }

    public function update(Group $group, array $data): ActionResult
    {
        if (Gate::denies('update', $group)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $data = self::validateWithRequest($data, (new GroupRequest)->setGroupId($group->id));

        return self::tryAction(
            function () use ($group, $data) {
                $data['image_url'] = ImageService::saveImage($data, $group, 'group');
                unset($data['image']);
                $group->update($data);
                $this->forget('group.all');

                return $group;
            },
            __('toast.group_updated_successfully'),
            __('toast.failed_to_update_group')
        );
    }

    public function destroy(Group $group): ActionResult
    {
        if (Gate::denies('delete', $group)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryAction(
            function () use ($group) {
                DB::transaction(static function () use ($group) {
                    $group->reservations()->upcoming()->delete();
                    $group->reservationTemplates()->delete();
                    $group->users()->detach();
                    $group->roles()->delete();
                    $group->delete();
                });
                ImageService::deleteImage($group);
                $this->forget('group.all');
            },
            __('toast.group_deleted_successfully'),
            __('toast.failed_to_delete_group')
        );
    }

    public function restore(Group $group): ActionResult
    {
        if (Gate::denies('restore', $group)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryAction(
            function () use ($group) {
                $group->restore();
                $this->forget('group.all');
            },
            __('toast.group_restored_successfully'),
            __('toast.failed_to_restore_group')
        );
    }
}
