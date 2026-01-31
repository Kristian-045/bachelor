<?php

namespace App\Http\Requests\Traits;

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Validation\Rule;

trait HasReservationValidation
{
    /**
     * Get shared base rules for reservations and templates
     */
    protected function getSharedBaseRules(): array
    {
        return [
            'reservation_data.sport_field_id' => ['required', 'integer', 'exists:sport_fields,id'],
            'reservation_data.start_time' => ['required', 'date_format:H:i'],
            'reservation_data.end_time' => ['required', 'date_format:H:i', 'after:reservation_data.start_time'],
        ];
    }

    /**
     * Get type-specific conditional rules
     */
    protected function getTypeSpecificRules(): array
    {
        return [
            'reservation_data.type_data.reason' => ['nullable', 'string', 'max:255'],
            'reservation_data.type_data.title' => ['nullable', 'string', 'max:255'],
            'reservation_data.type_data.cost' => ['nullable', 'numeric', 'min:0'],
            'reservation_data.type_data.max_people' => ['required_if:reservation_data.type,Capacity', 'integer', 'min:1'],
        ];
    }

    /**
     * Get reservation type rule
     */
    protected function getTypeRule(): array
    {
        return [
            'reservation_data.type' => [
                'required',
                Rule::enum(ReservationType::class),
            ],
        ];
    }

    /**
     * Get reserver rules for authenticated users
     */
    protected function getReserverRules(): array
    {
        if (!auth()->check()) {
            return [];
        }

        return [
            'reservation_data.reserver_id' => ['integer'],
            'reservation_data.reserver_type' => ['string', Rule::in([
                User::class,
                Group::class,
                Guest::class,
            ])],
        ];
    }

    /**
     * Get shared validation attributes
     */
    protected function getSharedValidationAttributes(): array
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
        ];
    }

    /**
     * Get type-specific validation attributes
     */
    protected function getTypeSpecificValidationAttributes(): array
    {
        return [
            'reservation_data.type_data.reason' => __('reason'),
            'reservation_data.type_data.title' => __('title'),
            'reservation_data.type_data.cost' => __('cost'),
            'reservation_data.type_data.max_people' => __('max people'),
        ];
    }

    /**
     * Get type-specific validation messages
     */
    protected function getTypeSpecificMessages(): array
    {
        $capacityLabel = __('reservation_' . ReservationType::Capacity->name);

        return [
            'reservation_data.type_data.cost.required_if' =>
                __('Pole :attribute je povinné, když :other je :value.', [
                    'value' => $capacityLabel,
                ]),
            'reservation_data.type_data.max_people.required_if' =>
                __('Pole :attribute je povinné, když :other je :value.', [
                    'value' => $capacityLabel,
                ]),
        ];
    }
}
