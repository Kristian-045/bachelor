<?php

namespace App\Http\Requests;

use App\Data\ReservationType;
use App\Http\Requests\Rules\StartTimeAfterNow;
use App\Http\Requests\Validators\ValidateMinMaxReservationDuration;
use App\Http\Requests\Validators\ValidateOpeningHours;
use App\Http\Requests\Validators\ValidateTimeAvailable;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservationRequest extends FormRequest
{

    public function rules(): array
    {
        $rules = [
            'reservation_data.sport_field_id' => ['required', 'integer', 'exists:sport_fields,id'],
            'reservation_data.date' => ['required', 'date', 'after_or_equal:' . date('d.m.Y')],
            'reservation_data.start_time' => ['required', 'date_format:H:i', new StartTimeAfterNow()],
            'reservation_data.end_time' => ['required', 'date_format:H:i', 'after:reservation_data.start_time'],
            'reservation_data.notes' => ['nullable', 'string', 'max:1000'],

            // Conditional rules for type
            'reservation_data.type_data.reason' => ['nullable', 'string', 'max:255'],
            'reservation_data.type_data.cost' => ['nullable', 'numeric', 'min:0'],
            'reservation_data.type_data.max_people' => ['required_if:reservation_data.type,Capacity', 'integer', 'min:1'],
        ];

        // For reserver user/group
        if (auth()->check()) {
            $rules['reservation_data.reserver_id'] = ['integer'];
            $rules['reservation_data.reserver_type'] = ['string', Rule::in([
                User::class, Group::class, Guest::class,
            ])];
        }
        // For guests
        if (!auth()->check()) {
            $rules['guest_data.name'] = ['exclude_if:is_creating,false', 'required', 'string', 'max:255'];
            $rules['guest_data.email'] = ['exclude_if:is_creating,false', 'required', 'email', 'max:255'];
            $rules['guest_data.phone'] = ['exclude_if:is_creating,false', 'required', 'string', 'max:20'];
        }
        return $rules;
    }

    public function validationAttributes(): array
    {
        return [
            'reservation_data.sport_field_id' => __('sport field'),
            'reservation_data.date' => __('date'),
            'reservation_data.start_time' => __('start time'),
            'reservation_data.end_time' => __('end time'),
            'reservation_data.notes' => __('notes'),
            'reservation_data.reserver_id' => __('reserver id'),
            'reservation_data.reserver_type' => __('reserver type'),
            'reservation_data.type' => __('reservation type'),

            // Guest attributes
            'guest_data.name' => __('name'),
            'guest_data.email' => __('email'),
            'guest_data.phone' => __('phone'),

            // Conditional attributes
            'reservation_data.type_data.reason' => __('reason'),
            'reservation_data.type_data.cost' => __('cost'),
            'reservation_data.type_data.max_people' => __('max people'),
        ];
    }


    public function messages(): array
    {
        $capacityLabel = __('reservation_' . ReservationType::Capacity->name);

        return [
            'reservation_data.type_data.cost.required_if' =>
                __('Pole :attribute je povinné, když :other je :value.', [
                    'value' => $capacityLabel,
                ]),

            'reservation_data.type_data.max_capacity.required_if' =>
                __('Pole :attribute je povinné, když :other je :value.', [
                    'value' => $capacityLabel,
                ]),
        ];
    }

    public function after(): array
    {
        return [
            new ValidateTimeAvailable,
            new ValidateOpeningHours,
            new ValidateMinMaxReservationDuration
        ];
    }
}
