<?php

namespace App\Livewire\Forms;


use App\Data\ActionResult;
use App\Data\ReservationType;
use App\Form\Helpers\ReserverOption;
use App\Livewire\Traits\HasForm;
use App\Models\Reservation;
use App\Services\GuestService;
use App\Services\ReservationService;
use Illuminate\Validation\ValidationException;
use Livewire\Form;

class ReservationForm extends Form
{
    use HasForm;

    public ?int $reserver_id = null;
    public ?string $reserver_type = null;
    public string|null $date = null;
    public string|null $start_time = null;
    public string|null $end_time = null;
    public ?int $sport_field_id = null;
    public ?string $type = null;

    public array $type_data = [];

    public ?string $token = null;

    public function setDefaults(array $options, ?Reservation $reservation, array $default_values): void
    {
        //resets values
        $this->type = ReservationType::Normal->value;
        $this->type_data = [];

        //fill default values
        $this->fill($default_values);

        //fill with reservation data
        if ($reservation && $reservation->exists) {
            $reservation_arr = $reservation->toArray();
            $reservation_arr['date'] = $reservation->start_time->format('Y-m-d');
            $reservation_arr['start_time'] = $reservation->start_time->format('H:i');
            $reservation_arr['end_time'] = $reservation->end_time->format('H:i');
            $reservation_arr['type_data'] = $reservation->expansion?->except(['id', 'reservation_id', 'reservation_template_id']) ?? [];
            $this->fill($reservation_arr);
        }

        if (!isset($this->reserver_id, $this->reserver_type) &&
            count($options['reservers']) > 0) {
            $reserver_option = ReserverOption::decode($options['reservers'][0]['id']);

            $this->reserver_id = $reserver_option['id'];
            $this->reserver_type = $reserver_option['type'];
        }

        if (count($options['times']) > 1) {
            $this->start_time ??= $options['times'][0]['id'];
            $this->end_time ??= $options['times'][2]['id']; // 1H apart
        }

        $this->sport_field_id ??= $options['sport_field_id'][0] ?? null;


    }


    public function store(): ActionResult
    {
        $service = app(ReservationService::class);

        return remapValidationErrors(
            fn() => $service->store($this->all()),
            'reservation_data'
        );
    }

    public function storeAsGuest(GuestForm $guest_data): ActionResult
    {
        $service = app(ReservationService::class);

        try {
            return $service->storeAsGuest($this->all(), $guest_data->all());
        } catch (ValidationException $e) {
            $prefixedErrors = collect($e->errors())
                ->mapWithKeys(function ($messages, $key) {
                    if (str_contains($key, 'guest_data.')) {
                        return [$key => $messages];
                    }
                    return ["reservation_data.{$key}" => $messages];
                })
                ->all();

            throw ValidationException::withMessages($prefixedErrors);
        }
    }

    public function update(Reservation $reservation): ActionResult
    {
        $service = app(ReservationService::class);

        return remapValidationErrors(
            fn() => $service->update($reservation, $this->all(), $this->token),
            'reservation_data'
        );
    }
}
