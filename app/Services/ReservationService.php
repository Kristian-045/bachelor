<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

class ReservationService extends BaseService
{
    public static function create(array $data): ActionResult
    {
        if(Gate::denies('create', [Reservation::class,$data])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }
        //todo authorize

        $data['start_time'] = Carbon::parse($data['date'] . ' ' . $data['start_time']);
        $data['end_time'] = Carbon::parse($data['date'] . ' ' . $data['end_time']);
        unset($data['date']);

        return self::tryAction(
            fn() => Reservation::create($data),
            __('toast.reservation_created_successfully'),
            __('toast.failed_to_create_reservation')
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
                'type' => User::class,
                'id' => $user->id,
                'name' => $user->name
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
            'type' => Group::class,
            'id' => $group->id,
            'name' => $group->name
        ])->toArray();

        return array_merge($reservers, $groupOptions);
    }



}
