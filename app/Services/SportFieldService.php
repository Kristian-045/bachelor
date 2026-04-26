<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\SportFieldRequest;
use App\Models\SportField;
use App\Services\Traits\HasServiceCache;
use App\Support\ReservationSqlHelper;
use DB;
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
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $data = self::validateWithRequest($data, new SportFieldRequest);

        return self::tryAction(
            function () use ($data) {
                $data['image_url'] = ImageService::saveImage($data, null, 'sport-field');
                unset($data['image']);
                $sport_field = SportField::create($data);
                $this->forget('sport_field.all');

                return $sport_field;
            },
            __('toast.sport_field_created_successfully'),
            __('toast.failed_to_create_sport_field')
        );
    }

    public function update(array $data, SportField $sportField, bool $force = false): ActionResult
    {
        if (Gate::denies('update', SportField::class)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $data = self::validateWithRequest($data, (new SportFieldRequest)->setUpdatingId($sportField->id));

        if (! $force && isset($data['opening_hours'])) {
            $conflictingIds = $this->getConflictingReservationIds($sportField, $data['opening_hours']);
            if (! empty($conflictingIds)) {
                return ActionResult::warning(
                    trans_choice('toast.sport_field_update_opening_hours_conflict', count($conflictingIds), ['count' => count($conflictingIds)]),
                    $conflictingIds,
                    httpCode: 409
                );
            }
        }

        return self::tryAction(
            function () use ($sportField, $data) {
                $data['image_url'] = ImageService::saveImage($data, $sportField, 'sport-field');
                unset($data['image']);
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
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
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

    private function getConflictingReservationIds(SportField $sportField, array $newOpeningHours): array
    {
        $driver = DB::getDriverName();
        $query = $sportField->reservations()->where('end_time', '>', now());

        $query->where(function ($q) use ($newOpeningHours, $driver) {
            foreach ($newOpeningHours as $dayIndex => $settings) {
                $q->orWhere(function ($subQ) use ($dayIndex, $settings, $driver) {
                    $dowSql = ReservationSqlHelper::getDayOfWeekExpression($driver);
                    $subQ->whereRaw("$dowSql = ?", [(string) $dayIndex]);

                    if ($settings['closed']) {
                        return;
                    }

                    $openTime = $settings['open'];
                    $closeTime = $settings['close'];

                    $startSql = ReservationSqlHelper::getTimeFormatExpression('start_time', $driver);
                    $endSql = ReservationSqlHelper::getTimeFormatExpression('end_time', $driver);

                    $subQ->where(function ($timeQ) use ($openTime, $closeTime, $startSql, $endSql) {
                        $timeQ->whereRaw("$startSql < ?", [$openTime])
                            ->orWhereRaw("$endSql > ?", [$closeTime]);
                    });
                });
            }
        });

        return $query->pluck('id')->toArray();
    }
}
