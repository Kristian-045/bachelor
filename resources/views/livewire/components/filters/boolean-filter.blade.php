<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public bool $value = false;

    public function mount(string $filterKey, string $target = 'user-table', string $label = ''): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter');

        $urlValue = request()->query($this->filterKey);
        $this->value = $urlValue === 'only' || $urlValue === 'with' || $urlValue === '1' || $urlValue === 'true';
    }
}; ?>

<div x-data="{
    update(name, value) {
        const url = new URL(window.location.href);
        if (value) {
            url.searchParams.set(name, 'with');
        } else {
            url.searchParams.delete(name);
        }
        window.history.pushState({}, '', url);
        $wire.dispatch('{{$target}}', {name: '{{$filterKey}}', value: value ? 'with' : ''});
    }
}"
class="py-2">
    <flux:field variant="inline" class="cursor-pointer">
        <flux:checkbox
            data-test="{{$filterKey}}-filter"
            id="{{ $filterKey }}"
            x-init="$el.checked = $wire.value"
            @change="update('{{ $filterKey }}', $event.target.checked)"
            class="cursor-pointer"
        />
        <flux:label for="{{ $filterKey }}" class="cursor-pointer">{{ $label }}</flux:label>
    </flux:field>
</div>
