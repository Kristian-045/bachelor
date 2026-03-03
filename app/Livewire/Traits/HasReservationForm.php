<?php

namespace App\Livewire\Traits;

use App\Data\FormSectionLayoutEnum;
use App\Data\ReservationType;
use App\Form\FormSection;
use App\Form\Inputs\Select;
use App\Form\Inputs\TextInput;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationService;
use App\Services\ReservationTemplateService;
use App\Services\SportFieldService;
use App\Services\TimeService;
use Carbon\Carbon;

trait HasReservationForm
{
    public array $reservation_data = [];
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
            FormSection::make([
                Select::make('reservation_data.reserver', __('For'))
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
                    ->options($this->options['time'])
                    ->option_label('id')
                    ->icon('o-clock'),
                Select::make('reservation_data.end_time', __('End time'))
                    ->options($this->options['time'])
                    ->option_label('id')
                    ->icon('o-clock'),
            ])->layout(FormSectionLayoutEnum::Flex),

            // Sport field selection
            Select::make('reservation_data.sport_field_id', __('Sport field'))
                ->options($this->options['sport_fields']),

            // Reservation type with conditional fields
            Select::make('reservation_data.type', __('Reservation type'))
                ->options($this->options['type'])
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
                ->visible(fn() => count($this->options['type']) > 1),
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

    /**
     * Set time options
     */
    protected function setTimeOptions(): void
    {
        $this->options['time'] = TimeService::getTimeOptions();

        $start = $this->getParsedTime('start_time', 0);
        $end = $this->getParsedTime('end_time', 2);

        if (!$this->isTemplate()) {
            $this->reservation_data['date'] = $start->format('Y-m-d');
        }

        $this->reservation_data['start_time'] = $start->format('H:i');
        $this->reservation_data['end_time'] = $end->format('H:i');
    }

    /**
     * Parse time from reservation data or use default
     */
    protected function getParsedTime(string $key, int $defaultIndex): Carbon
    {
        if (!empty($this->reservation_data[$key])) {
            // For templates, times are stored as time strings (H:i:s)
            // For reservations, times are stored as datetime strings
            if ($this->isTemplate() || !isset($this->reservation)) {
                return Carbon::parse($this->reservation_data[$key]);
            }
            return $this->reservation->{$key};
        }

        return Carbon::parse($this->options['time'][$defaultIndex]['id']);
    }

    /**
     * Set reserver options
     */
    protected function setReserverOptions(): void
    {
        if ($this->isTemplate()) {
            $this->options['reservers'] = ReservationTemplateService::getReserverOptions();
        } else {
            $this->options['reservers'] = ReservationService::getReserverOptions();
        }

        if (count($this->options['reservers']) > 1) {
            [$id, $type] = explode(':', $this->options['reservers'][0]['id']);
            $this->reservation_data['reserver_id'] ??= $id;
            $this->reservation_data['reserver_type'] ??= $type;
            $this->reservation_data['reserver'] =
                "{$this->reservation_data['reserver_id']}:{$this->reservation_data['reserver_type']}";
        }

    }

    /**
     * Set sport field options
     */
    protected function setSportFieldOptions(): void
    {
        $fields = app(SportFieldService::class)->getAll();

        $this->options['sport_fields'] = $fields;

        $this->reservation_data['sport_field_id'] ??= $fields->first()?->id;
    }

    /**
     * Set reservation type options
     */
    protected function setReservationType(): void
    {
        $this->options['type'] = ReservationService::allowedTypesForSelect();

        if ($this->is_creating) {
            // New reservation/template: empty type_data
            $this->reservation_data['type_data'] = [];
            $this->reservation_data['type'] = $this->options['type'][0]['value'];
        } else {
            // Editing existing reservation/template
            $model = $this->isTemplate()
                ? $this->reservation_template
                : $this->reservation;

            $typeEnum = $model->type;
            if ($typeEnum->relation()) {
                $this->reservation_data['type_data'] = $model->{$typeEnum->relation()}?->toArray() ?? [];
            } else {
                $this->reservation_data['type_data'] = [];
            }
        }
    }

    /**
     * Update reserver data when selection changes
     */
    public function updatedReservationDataReserver($value): void
    {
        [$id, $type] = explode(':', $value);
        $this->reservation_data['reserver_id'] = $id;
        $this->reservation_data['reserver_type'] = $type;
    }

    /**
     * Update sport field ID when selection changes
     */
    public function updatedReservationDataSportFieldId($value): void
    {
        $this->reservation_data['sport_field_id'] = (int)$value;
    }

    /**
     * Prepare data before saving (override in component if needed)
     */
    protected function prepareReservationData(): array
    {
        return $this->reservation_data;
    }
}
