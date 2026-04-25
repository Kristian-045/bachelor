<?php

namespace App\Http\Requests;

use App\Data\ReservationType;
use App\Http\Requests\Rules\StartTimeAfterNow;
use App\Http\Requests\Validators\ValidateFutureReservationLimit;
use App\Http\Requests\Validators\ValidateMinMaxReservationDuration;
use App\Http\Requests\Validators\ValidateOpeningHours;
use App\Http\Requests\Validators\ValidateTimeAvailable;
use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservationRequest extends FormRequest
{
    private ?int $updatingId = null;

    public function setUpdatingId(?int $id): void
    {
        $this->updatingId = $id;
    }

    protected function prepareForValidation(): void
    {
        $isUpdate = $this->updatingId !== null;
        $reservation = null;

        if ($isUpdate) {
            $reservation = Reservation::find($this->updatingId);
        }

        if ($this->has('reserver_type')) {
            $type = $this->reserver_type;
            if (! str_contains($type, '\\')) {
                $type = "App\\Models\\$type";
            }
            // Normalize to proper casing if needed (e.g. app\models\user -> App\Models\User)
            $map = [
                'app\models\user' => User::class,
                'app\models\group' => Group::class,
                'app\models\guest' => Guest::class,
            ];
            $normalized = $map[strtolower($type)] ?? $type;

            $this->merge([
                'reserver_type' => $normalized,
            ]);
        }

        if ($isUpdate && $reservation) {
            $this->mergeIfMissing([
                'sport_field_id' => $reservation->sport_field_id,
                'reserver_id' => $reservation->reserver_id,
                'reserver_type' => $reservation->reserver_type,
                'type' => $reservation->type->value,
                'date' => $reservation->start_time->toDateString(),
                'start_time' => $reservation->start_time->format('H:i'),
                'end_time' => $reservation->end_time->format('H:i'),
            ]);
        }
    }

    public function rules(): array
    {
        $isUpdate = $this->updatingId !== null;
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'reserver_id' => [
                $required,
                'integer',
                Rule::when(
                    in_array($this->reserver_type, [User::class, Group::class, Guest::class]),
                    function () {
                        return Rule::exists($this->reserver_type, 'id');
                    }
                ),
            ],
            'reserver_type' => [$required, 'string', function ($attribute, $value, $fail) {
                $allowed = [User::class, Group::class, Guest::class];
                if (!in_array($value, $allowed)) {
                    $fail(__('validation.exists', ['attribute' => $attribute]));
                }
            }],
            'date' => [$required, 'date', 'after_or_equal:today'],
            'start_time' => [$required, 'date_format:H:i', new StartTimeAfterNow],
            'end_time' => [$required, 'date_format:H:i', 'after:start_time'],
            'sport_field_id' => [$required, 'integer', 'exists:sport_fields,id'],
            'type' => [$required, Rule::enum(ReservationType::class)],
            'type_data' => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'reserver_id.required' => __('validation.required', ['attribute' => __('Reserver')]),
            'reserver_type.required' => __('validation.required', ['attribute' => __('Reserver')]),
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'sport_field_id' => __('sport field'),
            'date' => __('date'),
            'start_time' => __('start time'),
            'end_time' => __('end time'),
            'notes' => __('notes'),
            'reserver' => __('reserver'),
            'reserver_id' => __('reserver'),
            'reserver_type' => __('reserver type'),
            'type' => __('reservation type'),
        ];
    }

    public function after(): array
    {
        return [
            new ValidateTimeAvailable($this->updatingId),
            new ValidateOpeningHours,
            new ValidateMinMaxReservationDuration,
            new ValidateFutureReservationLimit,
        ];
    }
}
