<?php

namespace App\Http\Requests;

use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use App\Rules\TimeAvailable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservationRequest extends FormRequest
{

    public function rules(): array
    {
        $rules = [
            'reservation.sport_field_id' => ['required', 'integer', 'exists:sport_fields,id'],
            'reservation.date' => ['required', 'date', 'after_or_equal:today'],
            'reservation.start_time' => ['required', 'date_format:H:i'],
            'reservation.end_time' => ['required', 'date_format:H:i', 'after:reservation.start_time',
                new TimeAvailable(),],
            'reservation.notes' => ['nullable', 'string', 'max:1000'],
        ];

        // For reserver user/group
        if (auth()->check()) {
            $rules['reservation.reserver_id'] = ['integer'];
            $rules['reservation.reserver_type'] = ['string', Rule::in([
                User::class, Group::class, Guest::class,
            ])];
        }
        // For guests
        if (!auth()->check()) {
            $rules['guest.name'] = ['required', 'string', 'max:255'];
            $rules['guest.email'] = ['required', 'email', 'max:255'];
            $rules['guest.phone'] = ['required', 'string', 'max:20'];
        }
        return $rules;
    }

    public function validationAttributes(): array
    {
        return [
            'reservation.sport_field_id' => __('sport field'),
            'reservation.date' => __('date'),
            'reservation.start_time' => __('start time'),
            'reservation.end_time' => __('end time'),
            'reservation.notes' => __('notes'),
            'reservation.reserver_id' => __('reserver id'),
            'reservation.reserver_type' => __('reserver type'),

            // Guest attributes
            'guest.name' => __('guest name'),
            'guest.email' => __('guest email'),
            'guest.phone' => __('guest phone'),
        ];
    }

}
