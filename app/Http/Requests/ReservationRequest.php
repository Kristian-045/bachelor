<?php

namespace App\Http\Requests;

use App\Data\ReservationType;
use App\Http\Requests\Rules\StartTimeAfterNow;
use App\Http\Requests\Traits\HasReservationValidation;
use App\Http\Requests\Validators\ValidateFutureReservationLimit;
use App\Http\Requests\Validators\ValidateMinMaxReservationDuration;
use App\Http\Requests\Validators\ValidateOpeningHours;
use App\Http\Requests\Validators\ValidateTimeAvailable;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ReservationRequest extends FormRequest
{
    use HasReservationValidation;

    private ?int $updatingId = null;

    public function setUpdatingId(?int $id): void
    {
        $this->updatingId = $id;
    }

    public function rules(): array
    {
        return [
            'reserver_id' => ['integer'],
            'reserver_type' => ['string', Rule::in([
                User::class,
                Group::class,
                Guest::class,
            ])],
            'date' => ['required', 'date', 'after_or_equal:' . date('d.m.Y')],
            'start_time' => ['required', 'date_format:H:i', new StartTimeAfterNow()],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'sport_field_id' => ['required', 'integer', 'exists:sport_fields,id'],
            'type' => [Rule::enum(ReservationType::class)],
            'type_data' => ['nullable', 'array'],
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
            'reserver_id' => __('reserver id'),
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
