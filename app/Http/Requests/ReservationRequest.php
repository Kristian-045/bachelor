<?php

namespace App\Http\Requests;

use App\Http\Requests\Rules\StartTimeAfterNow;
use App\Http\Requests\Validators\ValidateOpeningHours;
use App\Http\Requests\Validators\ValidateTimeAvailable;
use App\Http\Requests\Validators\ValidateUnavailability;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReservationRequest extends FormRequest
{

    public function rules(): array
    {
        $rules = [
            'reservation_data.sport_field_id' => ['required', 'integer', 'exists:sport_fields,id'],
            'reservation_data.date' => ['required', 'date', 'after_or_equal:'.date('d.m.Y')],
            'reservation_data.start_time' => ['required', 'date_format:H:i',new StartTimeAfterNow()],
            'reservation_data.end_time' => ['required', 'date_format:H:i', 'after:reservation_data.start_time'],
            'reservation_data.notes' => ['nullable', 'string', 'max:1000'],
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
            $rules['guest_data.name'] = ['exclude_if:is_creating,false','required', 'string', 'max:255'];
            $rules['guest_data.email'] = ['exclude_if:is_creating,false','required', 'email', 'max:255'];
            $rules['guest_data.phone'] = ['exclude_if:is_creating,false','required', 'string', 'max:20'];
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

            // Guest attributes
            'guest_data.name' => __('guest name'),
            'guest_data.email' => __('guest email'),
            'guest_data.phone' => __('guest phone'),
        ];
    }

    public function after(): array
    {
        return [
            new ValidateTimeAvailable,
            new ValidateOpeningHours,
            new ValidateUnavailability,
        ];
    }
}
