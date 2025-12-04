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
            function () use ($user, $data) {
                $user->update($data);
            },
            [
                'message' => __('toast.profile_updated_successfully'),
                'redirect' => route('user.view', $user->id),
            ],
            __('toast.failed_to_update_profile')
        );
    }
    public static function delete(User $user): ActionResult
    {
        if (Gate::denies('delete', $user)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            function () use ($user) {
                $user->update(['email'=>'deactivate-'.$user->id.' '.$user->email]);
                $user->reservations()->upcoming()->delete();
                $user->recurringReservations()->delete();
                $user->groups()->detach();
                $user->delete();
            },
            [
                'message' => __('toast.user_deleted_successfully'),
                'redirect' => route('user.view', $user->id),
            ],
            __('toast.failed_to_delete_user')
        );
    }
}
