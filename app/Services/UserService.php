<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class UserService extends BaseService
{

    public static function update(User $user, array $data): ActionResult
    {
        if (Gate::denies('update', $user)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($user, $data) {
                $user->update($data);
            },
            __('toast.profile_updated_successfully'),
            __('toast.failed_to_update_profile')
        );
    }

    public static function delete(User $user): ActionResult
    {
        if (Gate::denies('delete', $user)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($user) {
                $user->update(['email' => 'deactivate-' . $user->id . ' ' . $user->email]);
                $user->reservations()->upcoming()->delete();
                $user->reservationTemplates()->delete();
                $user->groups()->detach();
                $user->delete();
            },
            __('toast.user_deleted_successfully'),
            __('toast.failed_to_delete_user')
        );
    }

    public static function restore(User $user): ActionResult
    {
        //todo
        if (Gate::denies('restore', $user)) {
            if (!$user->trashed()) {
                return ActionResult::warning(__('toast.user_not_deactivated'));
            }
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static function () use ($user) {
                $user->restore();
                $user->update([
                    'email' => explode(' ', $user->email)[1],
                ]);
            },
            __('toast.user_reactivated_successfully'),
            __('toast.failed_to_reactivate_user')
        );
    }
}
