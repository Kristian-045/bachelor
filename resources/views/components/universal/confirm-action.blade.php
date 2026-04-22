@props([
    'event',
    'title' => __('Are you sure?'),
    'text' => __('This action cannot be undone.'),
    'confirmLabel' => __('Confirm'),
    'cancelLabel' => __('Cancel'),
    'modalButtonClass' => 'btn-error btn-soft',
    'payload' => [],
    'confirmDataTest' => 'confirm-button',
    'buttonDataTest' => null,
    // Fallback button props
    'icon' => null,
    'buttonLabel' => __('Confirm'),
    'buttonClass' => 'btn-error btn-soft',
])

@php
    $name = 'confirm-' . md5($event . json_encode($payload));
@endphp

<div {{ $attributes->merge(['class' => 'contents']) }} wire:key="trigger-{{ $name }}">
    @if(isset($button) && $button->hasActualContent())
        <div data-test="{{ $buttonDataTest }}" x-on:click.stop="$flux.modal('{{ $name }}').show()" class="cursor-pointer contents">
            {{ $button }}
        </div>
    @elseif(isset($slot) && $slot->hasActualContent())
        <div data-test="{{ $buttonDataTest }}" x-on:click.stop="$flux.modal('{{ $name }}').show()" class="cursor-pointer contents">
            {{ $slot }}
        </div>
    @else
        <x-mary-button
            data-test="{{ $buttonDataTest }}"
            :icon="$icon"
            :label="$buttonLabel"
            class="{{ $buttonClass }} w-full"
            x-on:click.stop="$flux.modal('{{ $name }}').show()"
        />
    @endif

    <template x-teleport="body">
        <flux:modal :name="$name" class="min-w-[22rem]" wire:key="modal-{{ $name }}">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ $title }}</flux:heading>
                    <flux:text class="mt-2">
                        {{ $text }}
                    </flux:text>
                </div>

                <div class="flex gap-2">
                    <flux:spacer />

                    <flux:modal.close>
                        <flux:button variant="ghost">{{ $cancelLabel }}</flux:button>
                    </flux:modal.close>

                    <x-mary-button
                        data-test="{{ $confirmDataTest }}"
                        :label="$confirmLabel"
                        class="{{ $modalButtonClass }}"
                        x-on:click="$wire.dispatch('{{ $event }}', {{ json_encode($payload) }}); $flux.modal('{{ $name }}').close()"
                    />
                </div>
            </div>
        </flux:modal>
    </template>
</div>
