<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Forms\Helpers\ReservationFormDefaults;
use App\Livewire\Traits\HasForm;
use App\Models\Reservation;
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
        $this->resetErrorBag();
        ReservationFormDefaults::apply($this, $options, $reservation, $default_values);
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
