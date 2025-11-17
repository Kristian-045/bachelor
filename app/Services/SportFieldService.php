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
            function () use ($data) {
                $data['image_url'] = ImageService::saveImage($data, null, 'sport-field');
                return SportField::create($data);
            },
            static fn($sport_field) => [
                'message' => __('toast.sport_field_created_successfully'),
                'redirect' => route('sport-field.view', $sport_field->id),
            ],
            __('toast.failed_to_create_sport_field')
        );
    }

    public static function update(array $data, SportField $sportField): ActionResult
    {
        if (Gate::denies('update', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            function () use ($sportField, $data) {
                $data['image_url'] = ImageService::saveImage($data, $sportField, 'sport-field');
                $sportField->update($data);
            },
            [
                'message' => __('toast.sport_field_updated_successfully'),
                'redirect' => route('sport-field.view', $sportField->id),
            ],
            __('toast.failed_to_update_sport_field')
        );
    }


}
