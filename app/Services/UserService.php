<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\User;
use App\Services\BaseService;
use Illuminate\Support\Facades\Gate;

class UserService extends BaseService
{

    public static function delete($user): ActionResult
    {
        if (Gate::denies('delete', $user)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            function () use ($user) {
                return $user->delete();
            },
            [
                'message' => __('toast.user_deleted_successfully'),
                'redirect' => route('home'),
            ],
            __('toast.failed_to_delete_user')
        );
    }
}
