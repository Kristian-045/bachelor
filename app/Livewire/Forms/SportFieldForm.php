<?php

namespace App\Livewire\Forms;

use App\Livewire\Traits\HasForm;
use App\Models\SportField;
use App\Services\SportFieldService;
use App\Services\TimeService;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SportFieldForm extends Form
{
    use HasForm;

    public ?string $name = null;
    public $image = null;
    public ?int $capacity = null;
    public ?float $hourly_rate = null;
    public ?int $min_booking_duration = null;
    public ?int $max_booking_duration = null;
    public ?string $description = null;

    public array $opening_hours = [];
    public array $contact_information = [];

    public function setDefaults(): void
    {
        $this->resetErrorBag();

        $first_time_option = TimeService::getMinutesOptions()[0]['id'];

        $this->min_booking_duration = $first_time_option;
        $this->max_booking_duration = $first_time_option;

        $this->opening_hours = array_fill(0, 7, [
            'closed' => false,
            'open' => '06:00',
            'close' => '22:00',
        ]);
    }

    public function store()
    {
        $service = app(SportFieldService::class);
        return remapValidationErrors(fn() => $service->store($this->all()));
    }

    public function update(SportField $sportField, bool $force = false)
    {
        $service = app(SportFieldService::class);
        return remapValidationErrors(fn() => $service->update($this->all(), $sportField, $force));
    }
}
