<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\SportFieldUnavailability;
use Carbon\Carbon;
use Gate;

class SportFieldUnavailabilityService extends BaseService
{
    public static function create(array $data): ActionResult
    {
        if (Gate::denies('create', SportFieldUnavailability::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            fn() => SportFieldUnavailability::create($data),
            static fn() => [
                'message' => __('toast.sport_field_unavailability_created_successfully'),
                'redirect' => route('sport-field.view',$data['sport_field_id']),
            ],
            __('toast.failed_to_create_sport_field_unavailability')
        );
    }

    public static function update(array $data, SportFieldUnavailability $sport_field_unavailability): ActionResult
    {
        if (Gate::denies('update', SportFieldUnavailability::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            fn() => $sport_field_unavailability->update($data),
            static fn($model) => [
                'message' => __('toast.sport_field_unavailability_updated_successfully'),
                'redirect' => route('sport-field.view', $model),
            ],
            __('toast.failed_to_update_sport_field_unavailability')
        );
    }

    public static function delete(SportFieldUnavailability $sport_field_unavailability): ActionResult
    {
        if (Gate::denies('delete', SportFieldUnavailability::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            fn() => $sport_field_unavailability->delete(),
            __('toast.sport_field_unavailability_deleted_successfully'),
            __('toast.failed_to_delete_sport_field_unavailability')
        );
    }
}
