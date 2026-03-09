<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\ReservationStatus;
use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use App\Models\User;
use Arr;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Gate;
use Illuminate\Support\Facades\DB;
use JetBrains\PhpStorm\ArrayShape;
use Throwable;

class ReservationTemplateService extends BaseService
{

//        //todo implement this in service from livewire
//        if ($result->data instanceof ReservationTemplate) {
//            $message_from_generation = ReservationTemplateService::generate($result->data);
//            $this->toast(...$message_from_generation->toToast());
//            $this->dispatch('calendar-refresh');
//            $this->dispatch('reservation-template-refresh');
//

    //todo add created_by to service

    public function store(array $data): ActionResult
    {
        if (Gate::denies('create', [ReservationTemplate::class, $data])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }



        return self::tryTransactionalAction(
            static function () use ($data) {
                $template = ReservationTemplate::create($data);
                $type = ReservationType::from($data['type']);
                $type->service()?->store($template, $data['type_data'] ?? []);
                return $template;
            },
            __('toast.reservation_template_created_successfully'),
            __('toast.failed_to_create_reservation_template')
        );
    }

    public function update(ReservationTemplate $template, array $data): ActionResult
    {
        if (Gate::denies('update', [ReservationTemplate::class, $data, $template])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }
        $data = Arr::only($data, ['title', 'until_date', 'from_date', 'days_of_week']);

        return self::tryTransactionalAction(
            static function () use ($data, $template) {
                $template->update($data);
                return $template;
            },
            __('toast.reservation_template_updated_successfully'),
            __('toast.failed_to_updated_reservation_template')
        );
    }

    public static function delete(ReservationTemplate $template): ActionResult
    {
        if (Gate::denies('delete', [ReservationTemplate::class, $template])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static fn() => $template->delete(),
            __('toast.reservation_template_deleted_successfully'),
            __('toast.failed_to_delete_reservation_template')
        );
    }

    public static function deleteWithReservations(ReservationTemplate $template): ActionResult
    {
        if (Gate::denies('delete', [ReservationTemplate::class, $template])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static function () use ($template) {
                $template->reservations()->delete();
                $template->delete();
            },
            __('toast.reservation_template_deleted_successfully'),
            __('toast.failed_to_delete_reservation_template')
        );
    }

    public static function generate(ReservationTemplate $template): ActionResult
    {
        try {
            $result = self::generateReservations($template);

            if ($result['overlaps'] > 0) {
                $message = __('toast.reservations_generated_with_conflicts', [
                    'generated' => $result['generated'],
                    'skipped' => $result['overlaps']
                ]);
                return ActionResult::warning($message, $result);
            }

            $message = __('toast.reservations_generated_successfully', [
                'count' => $result['generated']
            ]);
            return ActionResult::success($message, $result);

        } catch (Throwable $e) {
            report($e);
            return ActionResult::error(__('toast.failed_to_generate_reservations'));
        }
    }

    /**
     * @throws Throwable
     */
    #[ArrayShape(['generated' => "int", 'overlaps' => "int"])]
    private static function generateReservations(ReservationTemplate $template): array
    {
        $dates = self::generateDates($template);
        $dates_chunks = array_chunk($dates, 500);

        $totalOverlaps = 0;
        $totalGenerated = 0;

        foreach ($dates_chunks as $date_chunk) {
            DB::transaction(static function () use (&$totalGenerated, &$totalOverlaps, $template, $date_chunk) {
                $data = [];
                $insertTimestamp = now();
                foreach ($date_chunk as $date) {
                    $data[$date] = [
                        'template_id' => $template->id,
                        'sport_field_id' => $template->sport_field_id,
                        'reserver_type' => $template->reserver_type,
                        'reserver_id' => $template->reserver_id,
                        'type' => $template->type,
                        'start_time' => Carbon::parse("$date {$template->start_time->format('H:i:s')}"),
                        'end_time' => Carbon::parse("$date {$template->end_time->format('H:i:s')}"),
                        'status' => ReservationStatus::Confirmed,
                        'created_at' => $insertTimestamp,
                        'updated_at' => $insertTimestamp,
                    ];
                }

                // Lock sport_field
                SportField::lockForUpdate()->find($template->sport_field_id);

                // Find overlapping dates
                $overlapping_dates = Reservation::where('sport_field_id', $template->sport_field_id)
                    ->where(function ($query) use ($data) {
                        foreach ($data as $row) {
                            $query->orWhere(function ($q) use ($row) {
                                $q->where('start_time', '<', $row['end_time'])
                                    ->where('end_time', '>', $row['start_time']);
                            });
                        }
                    })
                    ->pluck('start_time')
                    ->map(fn($t) => Carbon::parse($t)->toDateString())
                    ->unique()
                    ->toArray();
                $totalOverlaps += count($overlapping_dates);

                // Remove overlapping dates
                $valid = array_diff_key($data, array_flip($overlapping_dates));

                if (empty($valid)) {
                    return;
                }

                Reservation::insert($valid);

                $totalGenerated += count($valid);

                $validStartTimes = array_column($valid, 'start_time');
                $reservation_ids = Reservation::where('template_id', $template->id)
                    ->whereIn('start_time', $validStartTimes)
                    ->pluck('id')
                    ->toArray();

                self::createReservationTypes($template, $reservation_ids);

                $template->update(['generated_until_date' => $date_chunk[count($date_chunk) - 1]]);
            });
        }

        return [
            'generated' => $totalGenerated,
            'overlaps' => $totalOverlaps,
        ];
    }

    private static function createReservationTypes($template, $reservation_ids): void
    {
        $modelClass = $template->type->modelClass();
        $relation = $template->type->relation();

        // If 'Normal' or no model defined
        if (!$modelClass || !$relation) {
            return;
        }

        $templateExpansion = $template->{$relation};
        if (!$templateExpansion) {
            return;
        }
        $attributes = $templateExpansion->toArray();

        unset($attributes['id'], $attributes['reservation_id'], $attributes['reservation_template_id']);

        $data = [];
        foreach ($reservation_ids as $reservation_id) {
            $data[] =
                array_merge($attributes, [
                    'reservation_id' => $reservation_id,
                    'reservation_template_id' => null,
                ]);
        }

        $modelClass::insert($data);
    }


    private static function generateDates(ReservationTemplate $template): array
    {
        // Convert string days to integers
        $allowedDays = array_map('intval', $template->days_of_week);


        $startDate = Carbon::now();
        if ($template->generated_until_date) {
            $startDate = $startDate->max($template->generated_until_date->copy()->addDay());
        }
        if ($template->from_date) {
            $startDate = $startDate->max($template->from_date);
        }

        $max_generate_date = Carbon::now()->addDays(SettingService::get('reservation_gen_days'));

        $endDate = $template->until_date
            ? Carbon::parse($template->until_date)->min($max_generate_date)
            : $max_generate_date;

        $dates = [];
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            if (in_array($date->dayOfWeek, $allowedDays, true)) {
                $dates[] = $date->format('Y-m-d');
            }
        }
        return $dates;
    }

    public static function getReserverOptions(): array
    {
        if (!auth()->check()) {
            return [];
        }

        $user = auth()->user();
        $reservers = [];
        $can_manage_global = $user->canPerform('manage', 'reservation_template');
        if ($can_manage_global) {
            $reservers[] = [
                'id' => $user->id . ':' . User::class,
                'name' => __('You') . ' - ' . $user->name
            ];
        }

        $groups = $can_manage_global
            ? app(GroupService::class)->getAll()
            : $user->roles()
                ->whereHas('permissions', fn($query) => $query->where('code', 'manage_reservation_template_group'))
                ->with('group')
                ->get()
                ->pluck('group');

        $groupOptions = $groups->map(fn($group) => [
            'id' => $group->id . ':' . Group::class,
            'name' => __('Group') . ' - ' . $group->name
        ])->toArray();

        return array_merge($reservers, $groupOptions);
    }
}
