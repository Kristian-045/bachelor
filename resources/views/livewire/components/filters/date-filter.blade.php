<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public ?string $value = null;

    public function mount(string $filterKey, string $target = 'reservation-table', string $label = ''): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter by date');

        $this->value = request()->query($this->filterKey);
    }
}; ?>

<div x-data="{
    update(name, value) {
        const url = new URL(window.location.href);
        const paramName = `${name}`;
        if (value) {
            url.searchParams.set(paramName, value);
        } else {
            url.searchParams.delete(paramName);
        }
        window.history.pushState({}, '', url);
        $wire.dispatch('{{$target}}',
        {name:'{{$filterKey}}', value:value});
    }
}">
    <x-mary-input
        id="{{ $filterKey }}"
        name="{{ $filterKey }}"
        type="date"
        x-init="$el.value = $wire.value"
        @change="update('{{ $filterKey }}', $event.target.value)"
        :label="$label"
        icon="o-calendar"
        autocomplete="off"
    />
</div>
