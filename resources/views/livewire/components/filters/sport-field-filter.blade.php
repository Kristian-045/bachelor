<?php

use Livewire\Volt\Component;
use App\Models\SportField;
use Illuminate\Support\Collection;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public Collection $options;
    public array $value = [];

    public function mount(string $filterKey, string $target = 'reservation-table', string $label = ''): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter by sport field');
        $this->options = SportField::all(['id', 'name']);

        $urlValue = request()->query($this->filterKey);
        if ($urlValue) {
            $items = is_array($urlValue) ? $urlValue : explode(',', $urlValue);
            $this->value = array_map('intval', array_filter($items));
        }
    }

    public function updatedValue($value): void
    {
        if ($value === '__rm__') {
            return;
        }

        $this->dispatch($this->target, name: $this->filterKey, value: $this->value);

        // Update URL using the actual array state of the component
        $jsonValue = json_encode($this->value);
        $this->js("
            const url = new URL(window.location.href);
            let value = {$jsonValue};
            
            // Ensure value is an array and filter out any non-numeric/internal markers
            if (!Array.isArray(value)) {
                value = (value === null || value === undefined || value === '__rm__') ? [] : [value];
            }
            value = value.filter(v => v !== '__rm__');

            if (value.length > 0) {
                url.searchParams.set('{$this->filterKey}', value.join(','));
            } else {
                url.searchParams.delete('{$this->filterKey}');
            }
            window.history.pushState({}, '', url);
        ");
    }
}; ?>

<div>
    <x-mary-choices-offline
        :label="$label"
        wire:model.live="value"
        :options="$options"
        placeholder="{{ __('Search') }} ..."
        hint="{{ __('Select one or more sport fields') }}"
        searchable
        clearable
    />
</div>
