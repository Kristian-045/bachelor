<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $filterKeyFrom;
    public string $filterKeyTo;
    public string $target;
    public string $label;
    public ?string $fromValue = null;
    public ?string $toValue = null;

    public function mount(string $filterKeyFrom, string $filterKeyTo, string $target = 'user-table', string $label = ''): void
    {
        $this->filterKeyFrom = $filterKeyFrom;
        $this->filterKeyTo = $filterKeyTo;
        $this->target = $target;
        $this->label = $label ?: __('Date range');

        $this->fromValue = request()->query($this->filterKeyFrom);
        $this->toValue = request()->query($this->filterKeyTo);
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
        $wire.dispatch('{{$target}}', {name: name, value: value});
    }
}" class="@container" data-test="date-range-filter">
    <flux:label class="text-[12px] font-semibold pb-1.5">{{ $label }}</flux:label>

    <div class="flex flex-col @[350px]:flex-row @[350px]:items-center gap-2">
        <div class="flex flex-1 gap-2 items-center">
            <flux:label class="min-w-5 text-[12px]">{{ __('From') }}</flux:label>
            <div class="flex-1">
                <x-mary-input
                    id="{{ $filterKeyFrom }}"
                    name="{{ $filterKeyFrom }}"
                    type="date"
                    x-init="$el.value = $wire.fromValue"
                    @change="update('{{ $filterKeyFrom }}', $event.target.value)"
                    @clear="update('{{ $filterKeyFrom }}', '')"
                    autocomplete="off"
                />
            </div>
        </div>

        <div class="flex flex-1 gap-2 items-center">
            <flux:label class="min-w-5 text-[12px]">{{ __('To') }}</flux:label>
            <div class="flex-1">
                <x-mary-input
                    id="{{ $filterKeyTo }}"
                    name="{{ $filterKeyTo }}"
                    type="date"
                    x-init="$el.value = $wire.toValue"
                    @change="update('{{ $filterKeyTo }}', $event.target.value)"
                    @clear="update('{{ $filterKeyTo }}', '')"
                    autocomplete="off"
                />
            </div>
        </div>
    </div>
</div>
