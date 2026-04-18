<?php

namespace App\Livewire\Forms\Helpers;

use App\Form\Helpers\ReserverOption;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Data\ReservationType;

class ReservationFormDefaults
{
    public static function apply(
        object                               $form,
        array                                $options,
        Reservation|ReservationTemplate|null $reservation,
        array                                $default_values): void
    {
        // resets values
        $form->type = ReservationType::Normal->value;
        $form->type_data = [];
        $form->start_time = null;
        $form->end_time = null;
        $form->reserver_id = null;
        $form->reserver_type = null;

        //fill default values
        $form->fill($default_values);

        //fill with reservation data
        if ($reservation && $reservation->exists) {
            $reservation_arr = $reservation->toArray();

            if ($reservation instanceof Reservation) {
                $reservation_arr['date'] = $reservation->start_time->format('Y-m-d');
                $reservation_arr['start_time'] = $reservation->start_time->format('H:i');
                $reservation_arr['end_time'] = $reservation->end_time->format('H:i');
            } else {
                //template
                $reservation_arr['from_date'] = $reservation->from_date?->format('Y-m-d');
                $reservation_arr['until_date'] = $reservation->until_date?->format('Y-m-d');
            }

            $reservation_arr['type_data'] =
                $reservation->expansion?->except(['id', 'reservation_id', 'reservation_template_id']) ?? [];

            $form->fill($reservation_arr);
        } else if (!isset($form->reserver_id, $form->reserver_type) && count($options['reservers']) > 0) {
            $reserver_option = ReserverOption::decode($options['reservers'][0]['id']);

            $form->reserver_id = $reserver_option['id'];
            $form->reserver_type = $reserver_option['type'];
        }

        if (count($options['times']) > 1) {
            $form->start_time ??= $options['times'][0]['id'];
            $form->end_time ??= $options['times'][2]['id'];
        }

        $form->sport_field_id ??= $options['sport_fields']->first()?->id ?? null;
    }
}
