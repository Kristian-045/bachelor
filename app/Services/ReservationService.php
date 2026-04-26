<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\ReservationType;
use App\Events\Reservation\ReservationCreated;
use App\Events\Reservation\ReservationDeleted;
use App\Events\Reservation\ReservationUpdated;
use App\Form\Helpers\ReserverOption;
use App\Http\Requests\ReservationRequest;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

class ReservationService extends BaseService
{
    // for guest can be set to true only in storeAsGuest
    public function store(array $data, $forGuest = false): ActionResult
    {
        if (Gate::denies('store', [Reservation::class, $data, $forGuest])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $request = new ReservationRequest;
        $data = self::validateWithRequest($data, $request);

        [$data, $plain_token] = $this->prepareDataForSave($data);

        // validate type data
        $type_request = $data['type']->requestInstance();
        if ($type_request) {
            $data['type_data'] = remapValidationErrors(
                static fn() => self::validateWithRequest($data['type_data'] ?? [], $type_request),
                'type_data'
            );
        }

        return self::tryTransactionalAction(
            static function () use ($data, $plain_token, $request) {
                // Lock sport field to prevent concurrent reservation
                SportField::where('id', $data['sport_field_id'])->lockForUpdate()->first();

                self::validateAfterWithRequest($data, $request);

                $reservationData = $data;
                unset($reservationData['type_data']);
                $reservation = Reservation::create($reservationData);

                // create reservation expansion
                $data['type']->service()?->store($reservation, $data['type_data'] ?? []);

                if ($data['type'] !== ReservationType::Unavailability) {
                    event(new ReservationCreated($reservation, $plain_token));
                }

                $requireVerification = app(SettingService::class)->get('guest_email_verification_enabled', true);
                if ($data['reserver_type'] === Guest::class && $requireVerification && $reservation->verified_at === null) {
                    return ActionResult::warning(__('toast.reservation_created_successfully_needs_verification'), $reservation);
                }

                return $reservation;
            },
            __('toast.reservation_created_successfully'),
            __('toast.failed_to_create_reservation')
        );
    }

    /**
     * @throws Throwable
     */
    public function storeAsGuest(array $reservation_data, array $guest_data): ActionResult
    {
        return DB::transaction(function () use ($reservation_data, $guest_data) {
            $guest_service = app(GuestService::class);

            $guest_result = remapValidationErrors(
                fn() => $guest_service->store($guest_data),
                'guest_data'
            );

            if ($guest_result->isError()) {
                return $guest_result;
            }

            // Assign guest as reserver
            $reservation_data['reserver_id'] = $guest_result->data->id;
            $reservation_data['reserver_type'] = Guest::class;

            return $this->store($reservation_data, true);
        });
    }

    public function verifyGuest(Reservation $reservation): ActionResult
    {
        if ($reservation->verified_at !== null) {
            return ActionResult::warning(__('toast.reservation_already_verified'));
        }

        return self::tryAction(
            function () use ($reservation) {
                $plain_token = Str::random(64);
                $reservation->update([
                    'verified_at' => now(),
                    'token' => Hash::make($plain_token),
                ]);

                // Dispatch standard events (which sends the manage link)
                event(new ReservationCreated($reservation, $plain_token));

                return $plain_token;
            },
            __('toast.reservation_successfully_verified'),
            __('toast.failed_to_verify_reservation')
        );
    }

    public function update(Reservation $reservation, $data, ?string $auth_token = null): ActionResult
    {
        if (Gate::denies('update', [Reservation::class, $data, $reservation, $auth_token])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $request = new ReservationRequest;
        $request->setUpdatingId($reservation->id);
        $data = self::validateWithRequest($data, $request);

        [$data, $plain_token] = $this->prepareDataForSave($data, $reservation);

        // validate type data
        $type_request = $data['type']->requestInstance();
        if ($type_request) {
            $data['type_data'] = remapValidationErrors(
                static fn() => self::validateWithRequest($data['type_data'] ?? [], $type_request),
                'type_data'
            );
        }

        return self::tryTransactionalAction(
            static function () use ($data, $reservation, $plain_token, $request) {
                // Lock sport field to prevent concurrent reservation
                SportField::where('id', $data['sport_field_id'])->lockForUpdate()->first();

                self::validateAfterWithRequest($data, $request);

                $type = $data['type'];
                $oldType = $reservation->type;

                $reservationData = $data;
                unset($reservationData['type_data']);
                $reservation->update($reservationData);

                if ($oldType === $type) {
                    $type->service()?->update($reservation, $data['type_data'] ?? []);
                } else {
                    // Delete old extension
                    if ($relation = $oldType->relation()) {
                        $reservation->$relation?->delete();
                    }
                    // Create new extension
                    $type->service()?->store($reservation, $data['type_data'] ?? []);
                }
                if ($type !== ReservationType::Unavailability) {
                    event(new ReservationUpdated($reservation, $plain_token));
                }

                return $reservation;
            },
            __('toast.reservation_updated_successfully'),
            __('toast.failed_to_update_reservation')
        );
    }

    public function destroy(Reservation $reservation, ?string $token = null): ActionResult
    {
        if (Gate::denies('delete', [Reservation::class, $reservation, $token])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryTransactionalAction(
            static function () use ($reservation) {
                $reservation_array = $reservation->toArray();
                $reservation->type->service()?->destroy($reservation);
                $reservation->delete();
                if (ReservationType::from($reservation_array['type']) !== ReservationType::Unavailability) {
                    event(new ReservationDeleted($reservation->toArray()));
                }
            },
            __('toast.reservation_deleted_successfully'),
            __('toast.failed_to_delete_reservation')
        );
    }

    public function getReserverOptions(): array
    {
        if (!auth()->check()) {
            return [];
        }

        $user = auth()->user();

        $options = [
            ReserverOption::fromUser($user),
        ];
        $groups = $user->can('manage_reservation_global')
            ? app(GroupService::class)->getAll()
            : app(GroupService::class)->getGroupsByIds($user->getGroupsWithPermission('manage_reservation_group'));

        $groupOptions = $groups->map(fn($group) => ReserverOption::fromGroup($group));

        // Convert everything to the exact array format for Livewire
        return array_map(fn($option) => $option->toSelectArray(), array_merge($options, $groupOptions->all()));
    }

    private function prepareDataForSave(array $data, ?Reservation $reservation = null): array
    {
        $isUpdating = $reservation !== null;

        $data['start_time'] = Carbon::parse($data['date'] . ' ' . $data['start_time']);
        $data['end_time'] = Carbon::parse($data['date'] . ' ' . $data['end_time']);

        $data['total_cost'] = Reservation::calculateCost(
            (int)$data['sport_field_id'],
            $data['start_time'],
            $data['end_time']
        );

        $data['type'] = ReservationType::from($data['type']);

        unset($data['date'], $data['token']);

        if (!$isUpdating) {
            $isGuest = $data['reserver_type'] === Guest::class;

            if ($isGuest) {
                $plain_token = Str::random(64);
                $data['token'] = Hash::make($plain_token);

                $requireVerification = app(SettingService::class)->get('guest_email_verification_enabled', true);
                $isCreatorVerified = auth()->check() && auth()->user()->hasVerifiedEmail();

                if (!$requireVerification || $isCreatorVerified) {
                    $data['verified_at'] = now();
                }
            } else {
                $data['verified_at'] = now();
            }
        }

        return [$data, $plain_token ?? null];
    }

    // Return reservation types the given user can create.
    public function allowedTypes(): array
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

    public function allowedTypesForSelect(): array
    {
        return array_map(static fn(ReservationType $type) => [
            'value' => $type->name,
            'label' => __('reservation_' . $type->name),
        ], $this->allowedTypes());
    }
}
