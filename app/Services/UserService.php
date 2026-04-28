<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\Traits\HasServiceCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class UserService extends BaseService
{
    use HasServiceCache;

    public function getUsersByIds(array $ids): Collection
    {
        $ids = array_unique(array_filter($ids));
        if (empty($ids)) {
            return new Collection;
        }

        sort($ids);
        $key = 'user.ids.'.implode(',', $ids);

        return $this->remember($key, fn () => User::withTrashed()->whereIn('id', $ids)->get());
    }

    public function update(User $user, array $data): ActionResult
    {
        if (Gate::denies('update', $user)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $request = new UserRequest;
        $request->setUpdatingId($user->id);
        $data = self::validateWithRequest($data, $request);

        return self::tryAction(
            static function () use ($user, $data) {
                if ($user->email !== $data['email']) {
                    $user->email_verified_at = null;
                }

                if (isset($data['is_verified']) && auth()->user()?->canPerform('manage', 'user')) {
                    if ($data['is_verified'] && !$user->email_verified_at) {
                        $user->email_verified_at = now();
                    } elseif (!$data['is_verified'] && $user->email_verified_at) {
                        $user->email_verified_at = null;
                    }
                }

                unset($data['is_verified']);

                if (empty($data['password'])) {
                    unset($data['password']);
                }

                $user->update($data);
            },
            __('toast.profile_updated_successfully'),
            __('toast.failed_to_update_profile')
        );
    }

    public function destroy(User $user): ActionResult
    {
        if (Gate::denies('delete', $user)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryTransactionalAction(
            static function () use ($user) {
                if (auth()->check() && auth()->user()->is($user)) {
                    if (method_exists(auth()->guard(), 'logout')) {
                        auth()->logout();
                    }
                }

                $user->reservations()->upcoming()->delete();
                $user->reservationTemplates()->delete();
                $user->groups()->detach();
                $user->delete();
            },
            __('toast.user_deleted_successfully'),
            __('toast.failed_to_delete_user')
        );
    }

    public function restore(User $user): ActionResult
    {
        if (Gate::denies('restore', $user)) {
            if (! $user->trashed()) {
                return ActionResult::warning(__('toast.user_not_deactivated'));
            }

            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryTransactionalAction(
            static function () use ($user) {
                $user->restore();
            },
            __('toast.user_restored_successfully'),
            __('toast.failed_to_restore_user')
        );
    }

    public function regenerateCalendarToken(User $user): ActionResult
    {
        if (auth()->id() !== $user->id) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryAction(
            static function () use ($user) {
                $user->calendar_token = \Illuminate\Support\Str::random(60);
                $user->save();
            },
            __('toast.calendar_token_regenerated_successfully'),
            __('toast.failed_to_regenerate_calendar_token')
        );
    }
}
