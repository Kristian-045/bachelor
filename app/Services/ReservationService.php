<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Events\ReservationCreated;
use App\Events\ReservationDeleted;
use App\Events\ReservationUpdated;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

class ReservationService extends BaseService
{
    public static function create(array $data): ActionResult
    {
        if (Gate::denies('create', [Reservation::class, $data])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        $data['start_time'] = Carbon::parse($data['date'] . ' ' . $data['start_time']);
        $data['end_time'] = Carbon::parse($data['date'] . ' ' . $data['end_time']);
        unset($data['date']);

        return self::tryAction(
            function () use ($data) {
                $reservation = Reservation::create($data);
                event(new ReservationCreated($reservation));
            },
            __('toast.reservation_created_successfully'),
            __('toast.failed_to_create_reservation')
        );
    }

    public static function update(Reservation $reservation, array $data, array $signature): ActionResult
    {
        if (Gate::denies('temporarySigned', [$reservation, $signature])) {
            if (Gate::denies('update', [Reservation::class, $data, $reservation])) {
                return ActionResult::error(__(self::$unauthorizedMessage));
            }
        }

        $data['start_time'] = Carbon::parse($data['date'] . ' ' . $data['start_time']);
        $data['end_time'] = Carbon::parse($data['date'] . ' ' . $data['end_time']);
        unset($data['date']);

        return self::tryAction(
            function () use ($data, $reservation) {
                $reservation->update($data);
                event(new ReservationUpdated($reservation));
            },
            __('toast.reservation_updated_successfully'),
            __('toast.failed_to_updated_reservation')
        );
    }

    public static function delete(Reservation $reservation, array $signature = []): ActionResult
    {
        //todo not done
        if (Gate::denies('temporarySigned', [$reservation, $signature])) {
            if (Gate::denies('delete', [Reservation::class, $reservation])) {
                return ActionResult::error(__(self::$unauthorizedMessage));
            }
        }

        return self::tryAction(
            function () use ($reservation) {
                $data = $reservation->toArray();
                $reserver = $reservation->reserver;

                $reservation->delete();
                event(new ReservationDeleted($data));
            },
            __('toast.reservation_deleted_successfully'),
            __('toast.failed_to_delete_reservation')
        );
    }

    public static function getReserverOptions(): array
    {
        if (!auth()->check()) {
            return [];
        }

        $user = auth()->user();
        $reservers = [
            [
                'id' => $user->id . ':' . User::class,
                'name' => __('You') . ' - ' . $user->name
            ]
        ];

        $groups = $user->can('manage_reservation_global')
            ? Group::all()
            : $user->roles()
                ->whereHas('permissions', fn($query) => $query->where('code', 'manage_reservation_group'))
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
