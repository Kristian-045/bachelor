<?php

namespace App\Form\Inputs;

use App\Services\TimeService;

class OpeningHoursInput extends BaseInput
{
    private ?int $day_index = null;

    public function dayIndex(int $day_index): static
    {
        $this->day_index = $day_index;

        return $this;
    }

    public function getDayIndex(): ?int
    {
        return $this->day_index;
    }

    public function getSwitchInput(): SwitchInput
    {
        return SwitchInput::make($this->name.'.closed')
            ->withoutLabel();
    }

    public function getStartTimeInput()
    {
        return Select::make($this->name.'.open')
            ->options(TimeService::getTimeOptions())
            ->optionLabel('id')
            ->withoutLabel();
    }

    public function getEndTimeInput()
    {
        return Select::make($this->name.'.close')
            ->options(TimeService::getTimeOptions())
            ->optionLabel('id')
            ->withoutLabel();
    }

    public function component(): string
    {
        return 'opening-hours-input';
    }
}
