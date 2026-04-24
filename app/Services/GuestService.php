<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\GuestRequest;
use App\Models\Guest;
use App\Services\Traits\HasServiceCache;
use Gate;
use Illuminate\Database\Eloquent\Collection;

class GuestService extends BaseService
{
    use HasServiceCache;

    public function getGuestsByIds(array $ids): Collection
    {
        $ids = array_unique(array_filter($ids));
        if (empty($ids)) {
            return new Collection;
        }

        sort($ids);
        $key = 'guest.ids.'.implode(',', $ids);

        return $this->remember($key, fn () => Guest::withTrashed()->whereIn('id', $ids)->get());
    }

    public function store(array $data): ActionResult
    {
        $data = self::validateWithRequest($data, new GuestRequest);

        return self::tryAction(
            static function () use ($data) {
                $guest = Guest::withTrashed()->firstOrCreate([
                    'email' => $data['email'],
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                ]);

                if ($guest->trashed()) {
                    $guest->restore();
                }

                return $guest;
            },
            __('toast.guest_created_successfully'),
            __('toast.failed_to_create_guest'),
        );
    }

    public function update(Guest $guest, array $data): ActionResult
    {
        if (Gate::denies('update', $guest)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $data = self::validateWithRequest($data, (new GuestRequest)->setGuestId($guest->id));
        unset($data['gdpr_agreement']);

        return self::tryAction(
            static fn () => $guest->update($data),
            __('toast.guest_updated_successfully'),
            __('toast.failed_to_update_guest')
        );
    }

    public function destroy(Guest $guest): ActionResult
    {
        if (Gate::denies('delete', $guest)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryAction(
            static function () use ($guest) {
                $guest->reservations()->upcoming()->delete();
                $guest->delete();
            },
            __('toast.guest_deleted_successfully'),
            __('toast.failed_to_delete_guest')
        );
    }

    public function restore(Guest $guest): ActionResult
    {
        if (Gate::denies('restore', $guest)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryAction(
            function () use ($guest) {
                $guest->restore();
            },
            __('toast.guest_restored_successfully'),
            __('toast.failed_to_restore_guest')
        );
    }
}
