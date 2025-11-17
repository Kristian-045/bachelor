<?php

namespace App\Form\Inputs;


use App\Services\TimeService;

class OpeningHoursInput extends BaseInput
{
    private ?int $day_index;

    public function dayIndex(int $day_index): static
    {
        $this->day_index = $day_index;
        return $this;
    }

    public function getDayIndex(): int
    {
        return $this->day_index;
    }

    public function getSwitchInput(): SwitchInput
    {
        return SwitchInput::make($this->name.'.closed')
            ->withoutLabel();
    }

    public function getStartTimeInput(){
        return Select::make($this->name.'.startTime')
            ->options(TimeService::getTimeOptions())
            ->option_label('id')
            ->withoutLabel();
    }

    public function getEndTimeInput(){
        return Select::make($this->name.'.endTime')
            ->options(TimeService::getTimeOptions())
            ->option_label('id')
            ->withoutLabel();
    }

    function component(): string
    {
        return 'opening-hours-input';
    }
}
