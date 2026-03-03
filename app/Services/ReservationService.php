<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\ReservationStatus;
use App\Data\ReservationType;
use App\Events\Reservation\ReservationCreated;
use App\Events\Reservation\ReservationDeleted;
use App\Events\Reservation\ReservationUpdated;
use App\Http\Requests\ReservationRequest;
use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReservationService extends BaseService
{
    public function store(array $data): ActionResult
    {
        if (Gate::denies('create', [Reservation::class, $data])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        //todo uncomment later
//        $data = self::validateWithRequest($data, new ReservationRequest());

        [$data, $plain_token] = self::prepareDataForSave($data);

        return self::tryTransactionalAction(
            static function () use ($data, $plain_token) {
                // Lock sport field to prevent concurrent reservation
                SportField::where('id', $data['sport_field_id'])->lockForUpdate()->first();

                $reservation = Reservation::create($data);

                $type = ReservationType::from($data['type']);
                $type->service()?->create($reservation, $data['type_data'] ?? []);

                if ($type !== ReservationType::Unavailability) {
                    event(new ReservationCreated($reservation, $plain_token));
                }
            },
            __('toast.reservation_created_successfully'),
            __('toast.failed_to_create_reservation')
        );
    }

    public function update(Reservation $reservation, $data, ?string $auth_token = null): ActionResult
    {
        if (Gate::denies('update', [Reservation::class, $data, $reservation, $auth_token])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        [$data, $plain_token] = self::prepareDataForSave($data);

        return self::tryTransactionalAction(
            static function () use ($data, $reservation, $plain_token) {
                // Lock sport field to prevent concurrent reservation
                SportField::where('id', $data['sport_field_id'])->lockForUpdate()->first();

                $type = ReservationType::from($data['type']);
                $oldType = $reservation->type;

                $reservation->update($data);

                if ($oldType === $type) {
                    $type->service()?->update($reservation, $data['type_data'] ?? []);
                } else {
                    // Delete old extension
                    if ($relation = $oldType->relation()) {
                        $reservation->$relation?->delete();
                    }
                    // Create new extension
                    $type->service()?->create($reservation, $data['type_data'] ?? []);
                }
                if ($type !== ReservationType::Unavailability) {
                    event(new ReservationUpdated($reservation, $plain_token));
                }
            },
            __('toast.reservation_updated_successfully'),
            __('toast.failed_to_updated_reservation')
        );
    }

    public static function delete(Reservation $reservation, ?string $token = null): ActionResult
    {
        if (Gate::denies('delete', [Reservation::class, $reservation, $token])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static function () use ($reservation) {
                $reservation_array = $reservation->toArray();
                $reservation->type->service()?->delete($reservation);
                $reservation->delete();
                if (ReservationType::from($reservation_array['type']) !== ReservationType::Unavailability) {
                    event(new ReservationDeleted($reservation->toArray()));
                }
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
            ? app(GroupService::class)->getAll()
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

    private static function prepareDataForSave(array $data): array
    {
        $data['status'] ??= ReservationStatus::Confirmed;
        $data['start_time'] = Carbon::parse($data['date'] . ' ' . $data['start_time']);
        $data['end_time'] = Carbon::parse($data['date'] . ' ' . $data['end_time']);
        unset($data['date'], $data['token']);

        if ($data['reserver_type'] === Guest::class) {
            $plain_token = Str::random(64);
            $data['token'] = Hash::make($plain_token);
        }
        return [$data, $plain_token ?? null];
    }


    // Return reservation types the given user can create.
    public static function allowedTypes(): array
    {
        $user = Auth::user();

        return array_values(array_filter(ReservationType::cases(),
            static function (ReservationType $type) use ($user) {
                // Normal reservations can create by anybody
                if ($type === ReservationType::Normal) {
                    return true;
                }

                if ($user === null) {
                    return false;
                }

                return $user->canPerformOnAnyGroup('manage', $type->model_name());
            }));
    }

    public static function allowedTypesForSelect(): array
    {
        return array_map(static fn(ReservationType $type) => [
            'value' => $type->name,
            'label' => __('reservation_' . $type->name),
        ], self::allowedTypes());
    }

}
