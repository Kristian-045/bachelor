<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\SportField;
use Illuminate\Support\Facades\Gate;

class SportFieldService extends BaseService
{
    public static function create(array $data): ActionResult
    {
        if (Gate::denies('create', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            fn() => SportField::create($data),
            __('toast.reservation_created_successfully'),
            __('toast.failed_to_create_reservation')
        );
    }


}
