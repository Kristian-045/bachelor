<?php

use Livewire\Volt\Component;
use Illuminate\Support\Collection;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public array $options;
    public ?string $value = null;

    public function mount(string $filterKey, string $target, string $label, array $options): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label;
        $this->options = $options;

        $this->value = (string)request()->query($this->filterKey);
    }
}; ?>

<div x-data="{
    update(name, value) {
        const url = new URL(window.location.href);

        if (value) {
            url.searchParams.set(name, value);
        } else {
            url.searchParams.delete(name);
        }
        window.history.pushState({}, '', url);

        $wire.dispatch('{{ $target }}', { name: '{{ $filterKey }}', value: value });
    }
}" data-test="{{ $filterKey }}-filter">
    <x-mary-select
        id="{{ $filterKey }}"
        name="{{ $filterKey }}"
        :label="$label"
        wire:model="value"
        :options="array_merge([['id' => '', 'name' => __('All')]], $options)"
        @change="update('{{ $filterKey }}', $event.target.value)"
    />
</div>
