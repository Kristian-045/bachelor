<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\GroupRequest;
use App\Http\Requests\SportFieldRequest;
use App\Models\SportField;
use App\Services\Traits\HasServiceCache;
use Cache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;

class SportFieldService extends BaseService
{
    use HasServiceCache;

    public function getAll(): Collection
    {
        return $this->remember('sport_field.all', fn () => SportField::all());
    }


    public function store(array $data): ActionResult
    {
        if (Gate::denies('store', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        $data = self::validateWithRequest($data, new SportFieldRequest());

        return self::tryAction(
            function () use ($data) {
                $data['image_url'] = ImageService::saveImage($data, null, 'sport-field');
                $sport_field = SportField::create($data);
                $this->forget('sport_field.all');
                return $sport_field;
            },
            __('toast.sport_field_created_successfully'),
            __('toast.failed_to_create_sport_field')
        );
    }

    public function update(array $data, SportField $sportField): ActionResult
    {
        if (Gate::denies('update', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        $data = self::validateWithRequest($data, new SportFieldRequest());

        return self::tryAction(
            function () use ($sportField, $data) {
                $data['image_url'] = ImageService::saveImage($data, $sportField, 'sport-field');
                $sportField->update($data);
                $this->forget('sport_field.all');
                return $sportField;
            },
            __('toast.sport_field_updated_successfully'),
            __('toast.failed_to_update_sport_field')
        );
    }

    public function destroy(SportField $sportField): ActionResult
    {
        if (Gate::denies('delete', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            function () use ($sportField) {
                $sportField->delete();
                ImageService::deleteImage($sportField);
                $this->forget('sport_field.all');
            },
            __('toast.sport_field_deleted_successfully'),
            __('toast.failed_to_delete_sport_field')
        );
    }

}
