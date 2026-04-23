<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public string $placeholder = '';
    public ?string $value = null;
    public string $icon = 'o-magnifying-glass';

    public function mount(string $filterKey, string $target = 'user-table', string $label = '', string $icon = '', string $placeholder = ''): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter');
        $this->placeholder = $placeholder ?: __('Search') . '...';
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
}" data-test="{{ $filterKey }}-filter">
    <x-mary-input
        id="{{ $filterKey }}"
        name="{{ $filterKey }}"
        x-init="$el.value = $wire.value"
        @input.debounce.300ms="update('{{ $filterKey }}', $event.target.value)"
        :label="$label"
        :placeholder="$placeholder"
        :icon="$icon"
        clearable
        @clear="update('{{ $filterKey }}', '')"
        autocomplete="off"
    />
</div>
