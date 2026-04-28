<?php

use Livewire\Volt\Component;
use App\Queries\ReservationTemplateQuery;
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
        $this->label = $label ?: __('Filter by template');

        $queryHelper = new ReservationTemplateQuery();
        $templates = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation_template')
            ->with('reserver')
            ->get();

        $this->options = $templates->map(function ($template) {
            return [
                'id' => $template->id,
                'name' => $template->title ?: __('Template') . " #{$template->id}",
                'reserver' => $template->reserver?->name,
            ];
        });

        $urlValue = request()->query($this->filterKey);
        if ($urlValue) {
            $items = is_array($urlValue) ? $urlValue : explode(',', $urlValue);
            $this->value = array_map('intval', array_filter($items));
        }
    }
}; ?>

<div x-data="{
    update(name, value) {
        const url = new URL(window.location.href);
        value = (value ?? []).filter(v => v !== '__rm__');

        if (value.length > 0) {
            url.searchParams.set(name, value.join(','));
        } else {
            url.searchParams.delete(name);
        }
        window.history.pushState({}, '', url);

        $wire.dispatch('{{ $target }}', { name: '{{ $filterKey }}', value: value });
    }
}" data-test="template-filter">
    <x-mary-choices-offline
        :label="$label"
        wire:model="value"
        :options="$options"
        placeholder="{{ __('Search') }} ..."
        :no-result-text="__('No results found.')"
        searchable
        clearable
        @change-selection="update('{{ $filterKey }}', $event.detail.value)"
    >
        @scope('item', $option)
            <div class="flex flex-col justify-center items-start px-3 py-3 hover:bg-base-200">
                <span class="font-medium">{{ $option['name'] }}</span>
                <span class="text-xs text-zinc-500">{{ $option['reserver'] }}</span>
            </div>
        @endscope
    </x-mary-choices-offline>
</div>
