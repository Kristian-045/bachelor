<?php

use Livewire\Volt\Component;

new class extends Component {
    public bool $open = false;

    public string $event;
    public string $title = 'Are you sure?';
    public string $text = 'This action cannot be undone.';
    public string $buttonLabel = 'Delete';
    public string $confirmLabel = 'Confirm';
    public string $cancelLabel = 'Cancel';
    public string $buttonClass = 'btn-error btn-soft';
    public string $modalButtonClass = 'btn-error btn-soft';
    public ?string $icon = null;
    public array $payload = [];

    public function confirm(): void
    {
        $this->dispatch($this->event, ...$this->payload);
        $this->open = false;
    }
};
?>
<div>
    <x-mary-button
        :icon="$icon"
        :label="$buttonLabel"
        class="{{ $buttonClass }} w-full"
        wire:click="$set('open', true)"
    />

    <template x-teleport="body">
        <x-mary-modal wire:model="open" icon="o-exclamation-triangle">
            <x-slot:title>
                {{ __($title) }}
            </x-slot:title>

            <flux:text>
                {{ __($text) }}
            </flux:text>

            <x-slot:actions>
                <x-mary-button
                    :label="__($cancelLabel)"
                    wire:click="$set('open', false)"
                />

                <x-mary-button
                    :label="__($confirmLabel)"
                    :class="$modalButtonClass"
                    wire:click="confirm"
                    wire:loading.attr="disabled"
                />
            </x-slot:actions>
        </x-mary-modal>
    </template>
</div>
