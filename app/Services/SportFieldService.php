<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\SportFieldRequest;
use App\Models\SportField;
use Illuminate\Support\Facades\Gate;

class SportFieldService extends BaseService
{
    public static function store(array $data): ActionResult
    {
        if (Gate::denies('store', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        self::validateWithRequest($data, SportFieldRequest::class);

        return self::tryAction(
            static function () use ($data) {
                $data['image_url'] = ImageService::saveImage($data, null, 'sport-field');
                return SportField::create($data);
            },
            __('toast.sport_field_created_successfully'),
            __('toast.failed_to_create_sport_field')
        );
    }

    public static function update(array $data, SportField $sportField): ActionResult
    {
        if (Gate::denies('update', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        self::validateWithRequest($data, SportFieldRequest::class);

        return self::tryAction(
            static function () use ($sportField, $data) {
                $data['image_url'] = ImageService::saveImage($data, $sportField, 'sport-field');
                $sportField->update($data);
                return $sportField;
            },
            __('toast.sport_field_updated_successfully'),
            __('toast.failed_to_update_sport_field')
        );
    }

    public static function destroy(SportField $sportField): ActionResult
    {
        if (Gate::denies('destroy', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($sportField) {
                $sportField->delete();
            },
            __('toast.sport_field_deleted_successfully'),
            __('toast.failed_to_delete_sport_field')
        );
    }

}
