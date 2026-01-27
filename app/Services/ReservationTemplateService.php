<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\ReservationStatus;
use App\Data\ReservationType;
use App\Models\Group;
use App\Models\ReservationTemplate;
use App\Models\User;
use Gate;

class ReservationTemplateService extends BaseService
{
    //todo when to make them generate reservation
    public static function create(array $data): ActionResult
    {
        if (Gate::denies('create', [ReservationTemplate::class, $data])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static fn() => ReservationTemplate::create($data),
            __('toast.reservation_template_created_successfully'),
            __('toast.failed_to_create_reservation_template')
        );
    }

    public static function update(ReservationTemplate $reservation, $data): ActionResult
    {
        if (Gate::denies('update', [ReservationTemplate::class, $reservation, $data])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static function () use ($data, $reservation) {
                $reservation->update($data);
            },
            __('toast.reservation_template_updated_successfully'),
            __('toast.failed_to_updated_reservation_template')
        );
    }

    public static function delete(ReservationTemplate $reservation): ActionResult
    {
        if (Gate::denies('delete', [ReservationTemplate::class, $reservation])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static fn() => $reservation->delete(),
            __('toast.reservation_template_deleted_successfully'),
            __('toast.failed_to_delete_reservation_template')
        );
    }


    public static function getReserverOptions(): array
    {
        if (!auth()->check()) {
            return [];
        }

        $user = auth()->user();
        $reservers = [];
        $can_manage_global = $user->canPerform('manage','reservation_template');
        if ($can_manage_global) {
            $reservers[] = [
                'id' => $user->id . ':' . User::class,
                'name' => __('You') . ' - ' . $user->name
            ];
        }

        $groups = $can_manage_global
            ? Group::all()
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
