<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Reservation;
use App\Models\SportFieldUnavailability;
use Carbon\Carbon;
use DB;
use Gate;
use function Livewire\after;

class SportFieldUnavailabilityService extends BaseService
{
    public static function create(array $data): ActionResult
    {
        if (Gate::denies('create', SportFieldUnavailability::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            function () use ($data) {
                DB::transaction(function () use ($data) {
                    self::deleteOverlappingReservations($data);
                    SportFieldUnavailability::create($data);
                });
            },
            static fn() => [
                'message' => __('toast.sport_field_unavailability_created_successfully'),
                'redirect' => route('sport-field.view', $data['sport_field_id']),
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
            function () use ($data, $sport_field_unavailability) {
                DB::transaction(function () use ($data, $sport_field_unavailability) {
                    $sport_field_unavailability->update($data);
                    self::deleteOverlappingReservations($data);
                });
            },
            static fn() => [
                'message' => __('toast.sport_field_unavailability_updated_successfully'),
                'redirect' => route('sport-field.view', $data['sport_field_id']),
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

    private static function deleteOverlappingReservations($data): void
    {
        $data['start_time']= Carbon::parse($data['start_time']);
        $data['end_time']= Carbon::parse($data['end_time']);
        Reservation::where('sport_field_id', $data['sport_field_id'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->delete();
    }
}
