<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Forms\Helpers\ReservationFormDefaults;
use App\Livewire\Traits\HasForm;
use App\Models\ReservationTemplate;
use App\Services\ReservationTemplateService;
use Livewire\Form;

class ReservationTemplateForm extends Form
{
    use HasForm;

    // template data
    public ?string $from_date = null;

    public ?string $until_date = null;

    public ?string $title = null;

    public array $days_of_week = [];

    // base reservation data
    public ?int $reserver_id = null;

    public ?string $reserver_type = null;

    public ?string $start_time = null;

    public ?string $end_time = null;

    public ?int $sport_field_id = null;

    public ?string $type = null;

    public array $type_data = [];

    public function setDefaults(array $options, ?ReservationTemplate $reservation, array $default_values): void
    {
        $this->resetErrorBag();

        $this->days_of_week = [];
        $this->from_date = null;
        $this->until_date = null;
        $this->title = null;
        $this->reserver_id = null;
        $this->reserver_type = null;

        ReservationFormDefaults::apply($this, $options, $reservation, $default_values);
    }

    public function store(): ActionResult
    {
        $service = app(ReservationTemplateService::class);

        return remapValidationErrors(
            fn () => $service->store($this->all()),
            'reservation_data'
        );
    }

    public function update(ReservationTemplate $reservation): ActionResult
    {
        $service = app(ReservationTemplateService::class);

        return remapValidationErrors(
            fn () => $service->update($reservation, $this->all()),
            'reservation_data'
        );
    }
}
