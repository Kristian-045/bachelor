<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Guest;
use Gate;
use Livewire\Volt\Contracts\Action;

class GuestService extends BaseService
{
    public static function create(array $data): ActionResult
    {
        return self::tryAction(
            static fn() => Guest::create($data),
            __('toast.guest_created_successfully'),
            __('toast.failed_to_create_guest'),
        );
    }

    public static function update(Guest $guest, array $data): ActionResult
    {
        if (Gate::denies('update', $guest)) {
            return  ActionResult::error(__(self::$unauthorizedMessage));
        }
        return self::tryAction(
            static fn() => $guest->update($data),
            __('toast.guest_updated_successfully'),
            __('toast.failed_to_update_guest')
        );
    }

    public static function delete(Guest $guest): ActionResult
    {
        if (Gate::denies('delete', $guest)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static fn() => $guest->delete(),
            __('toast.guest_deleted_successfully'),
            __('toast.failed_to_delete_guest')
        );
    }

}
