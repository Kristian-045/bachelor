<?php

namespace App\Livewire\Traits;

use App\Data\FormSectionLayoutEnum;
use App\Data\ReservationType;
use App\Form\FormSection;
use App\Form\Inputs\ReserverSearchInput;
use App\Form\Inputs\Select;
use App\Form\Inputs\TextInput;
use App\Services\ReservationService;
use App\Services\ReserverSearchService;
use App\Services\SportFieldService;
use App\Services\TimeService;

trait HasReservationForm
{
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
            FormSection::make([
                ReserverSearchInput::make('reserver', __('Reserver'))
                    ->options($this->options['reservers']),

            ])->visible(fn () => auth()->check() && ($this->is_creating || (! $this->isTemplate() && $this->canManageReservers())))
                ->style('md:col-span-2'),

            // Date field (only for reservations, not templates)
            TextInput::make('reservation_data.date', __('Date'))
                ->type('date')
                ->visible(fn () => ! $this->isTemplate()),

            // Time fields
            FormSection::make([
                Select::make('reservation_data.start_time', __('Start time'))
                    ->options($this->options['times'])
                    ->optionLabel('id'),
                Select::make('reservation_data.end_time', __('End time'))
                    ->options($this->options['times'])
                    ->optionLabel('id'),
            ])->layout(FormSectionLayoutEnum::Flex),

            // Sport field selection
            Select::make('reservation_data.sport_field_id', __('Sport field'))
                ->options($this->options['sport_fields']),

            // Reservation type with conditional fields
            Select::make('reservation_data.type', __('Reservation type'))
                ->options($this->options['types'])
                ->optionLabel('label')
                ->optionValue('value')
                ->conditionalFields(ReservationType::Unavailability->name, [
                    TextInput::make('reservation_data.type_data.reason', __('Reason')),
                ])
                ->conditionalFields(ReservationType::Capacity->name, [
                    TextInput::make('reservation_data.type_data.title', __('Title')),
                    TextInput::make('reservation_data.type_data.cost', __('Cost'))
                        ->type('number')
                        ->step('0.01'),
                    TextInput::make('reservation_data.type_data.max_people', __('Max people'))
                        ->type('number'),
                ])
                ->visible(fn () => count($this->options['types']) > 1),
        ];
    }

    protected function canManageReservers(): bool
    {
        $action = $this->isTemplate() ? 'reservation_template' : 'reservation';

        return auth()->user()?->canPerformOnAnyGroup('manage', $action) ?? false;
    }

    /**
     * Initialize shared options
     */
    protected function initSharedOptions(): void
    {
        $this->setTimeOptions();
        $this->setReserverOptions();
        $this->setSportFieldOptions();
        $this->setReservationTypes();
    }

    protected function initReserver($form): void
    {
        if ($form->reserver_id && $form->reserver_type) {
            $type = match ($form->reserver_type) {
                \App\Models\User::class => 'User',
                \App\Models\Group::class => 'Group',
                \App\Models\Guest::class => 'Guest',
                default => $form->reserver_type
            };
            $this->reserver = $type.':'.$form->reserver_id;
        } else {
            $this->reserver = '';
        }

        $this->searchReserver();
    }

    protected function setTimeOptions(): void
    {
        $this->options['times'] = TimeService::getTimeOptions();
    }

    protected function setReserverOptions(): void
    {
        $this->searchReserver();
    }

    public function searchReserver(string $value = ''): void
    {
        $permissions = $this->isTemplate()
            ? ['manage_reservation_template_group']
            : ['manage_reservation_group'];

        $globalAction = $this->isTemplate() ? 'reservation_template' : 'reservation';

        $this->options['reservers'] = app(ReserverSearchService::class)->search(
            user: auth()->user(),
            value: $value,
            permissions: $permissions,
            globalAction: $globalAction,
            selectedIds: $this->reserver ? [$this->reserver] : []
        );
    }

    protected function setSportFieldOptions(): void
    {
        $fields = app(SportFieldService::class)->getAll();
        $this->options['sport_fields'] = $fields;
    }

    protected function setReservationTypes(): void
    {
        $service = app(ReservationService::class);
        $this->options['types'] = $service->allowedTypesForSelect();
    }

    /**
     * Update reserver data when selection changes
     */
    public function updatedReserver($value): void
    {
        if (! $value || ! str_contains($value, ':')) {
            $this->reservation_data->reserver_id = null;
            $this->reservation_data->reserver_type = null;
            $this->reserver = '';
        } else {
            [$type, $id] = explode(':', $value);

            // Map short names to FQCNs
            $type = match ($type) {
                'User' => \App\Models\User::class,
                'Group' => \App\Models\Group::class,
                'Guest' => \App\Models\Guest::class,
                default => $type
            };

            $this->reservation_data->reserver_id = (int) $id;
            $this->reservation_data->reserver_type = $type;
        }

        $this->searchReserver();
    }
}
