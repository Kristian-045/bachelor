<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public ?string $value = null;
    public string $icon = 'o-magnifying-glass';

    public function mount(string $filterKey, string $target = 'user-table', string $label = '', string $icon = ''): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter');
        if($icon) $this->icon = $icon;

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
        x-init="$el.value = $wire.value"
        @input.debounce.300ms="update('{{ $filterKey }}', $event.target.value)"
        :label="$label"
        :icon="$icon"
        clearable
        @clear="update('{{ $filterKey }}', '')"
    />
</div>
