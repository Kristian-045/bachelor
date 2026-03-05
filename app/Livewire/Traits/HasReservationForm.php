<?php

namespace App\Livewire\Traits;

use App\Data\FormSectionLayoutEnum;
use App\Data\ReservationType;
use App\Form\FormSection;
use App\Form\Inputs\Select;
use App\Form\Inputs\TextInput;
use App\Services\ReservationService;
use App\Services\ReservationTemplateService;
use App\Services\SportFieldService;
use App\Services\TimeService;

trait HasReservationForm
{
//    todo fix this inside reservation template
    //public array $reservation_data = [];
    public string $reserver = '';
    public array $options = [];

    /**
     * Determine if this is a template form
     */
    protected function isTemplate(): bool
    {
        return property_exists($this, 'is_template') && $this->is_template;
    }

    /**
     * Get shared reservation fields
     */
    protected function getSharedReservationFields(): array
    {
        return [
            // Reserver selection (for logged-in users)
            //todo fix in template removed reservatio data
            FormSection::make([
                Select::make('reserver', __('For'))
                    ->options($this->options['reservers']),

            ])->visible(fn() => auth()->check() && $this->is_creating)
                ->style('md:col-span-2'),

            // Date field (only for reservations, not templates)
            TextInput::make('reservation_data.date', __('Date'))
                ->type('date')
                ->visible(fn() => !$this->isTemplate()),

            // Time fields
            FormSection::make([
                Select::make('reservation_data.start_time', __('Start time'))
                    ->options($this->options['times'])
                    ->option_label('id'),
                Select::make('reservation_data.end_time', __('End time'))
                    ->options($this->options['times'])
                    ->option_label('id'),
            ])->layout(FormSectionLayoutEnum::Flex),

            // Sport field selection
            Select::make('reservation_data.sport_field_id', __('Sport field'))
                ->options($this->options['sport_fields']),

            // Reservation type with conditional fields
            Select::make('reservation_data.type', __('Reservation type'))
                ->options($this->options['types'])
                ->option_label('label')
                ->option_value('value')
                ->conditionalFields(ReservationType::Unavailability->name, [
                    TextInput::make('reservation_data.type_data.reason', __('Reason')),
                ])
                ->conditionalFields(ReservationType::Capacity->name, [
                    TextInput::make('reservation_data.type_data.title', __('Title')),
                    TextInput::make('reservation_data.type_data.cost', __('Cost'))
                        ->type('number')
                        ->step('0.01'),
                    TextInput::make('reservation_data.type_data.max_people', __('Max people'))
                        ->type('number')
                ])
                ->visible(fn() => count($this->options['types']) > 1),
        ];
    }

    /**
     * Initialize shared options
     */
    protected function initSharedOptions(): void
    {
        $this->setTimeOptions();
        $this->setReserverOptions();
        $this->setSportFieldOptions();
        $this->setReservationType();
    }

    protected function setTimeOptions(): void
    {
        $this->options['times'] = TimeService::getTimeOptions();
    }

    protected function setReserverOptions(): void
    {
        if ($this->isTemplate()) {
            $this->options['reservers'] = ReservationTemplateService::getReserverOptions();
        } else {
            $service = app(ReservationService::class);
            $this->options['reservers'] = $service->getReserverOptions();
        }
    }

    protected function setSportFieldOptions(): void
    {
        $fields = app(SportFieldService::class)->getAll();
        $this->options['sport_fields'] = $fields;
    }

    protected function setReservationType(): void
    {
        $service = app(ReservationService::class);
        $this->options['types'] = $service->allowedTypesForSelect();
    }

    /**
     * Update reserver data when selection changes
     */
    public function updatedReserver($value): void
    {
        [$id, $type] = explode(':', $value);
        $this->reservation_data->reserver_id = $id;
        $this->reservation_data->reserver_type = $type;
    }
}
