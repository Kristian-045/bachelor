@props([
    'placeholder' => null,
    'icon' => 'o-magnifying-glass'
])

<x-mary-input
    {{ $attributes->whereStartsWith('wire:model') }}
    placeholder="{{ $placeholder ?? __('Search ...') }}"
>
    <x-slot:append>
        <x-mary-button
            icon="{{ $icon }}"
            class="join-item"
            spinner
        />
    </x-slot:append>
</x-mary-input>
