@props([
    'event',
    'restoreEvent' => null,
    'label' => __('Selected items'),
    'confirmTitle' => null,
    'confirmText' => null,
    'restoreTitle' => null,
    'restoreText' => null,
    'buttonLabel' => __('Delete'),
    'buttonIcon' => 'o-trash',
    'confirmDataTest' => 'confirm-bulk-action-btn',
    'restoreDataTest' => 'bulk-restore-button',
    'confirmRestoreDataTest' => 'confirm-bulk-restore-btn',
])

@php
    $wireModel = $attributes->wire('model');
    $confirmTitle = $confirmTitle ?? $label;
    $confirmText = $confirmText ?? __('Are you sure you want to delete selected items?');
    $restoreTitle = $restoreTitle ?? __('Restore items');
    $restoreText = $restoreText ?? __('Are you sure you want to restore selected items?');
@endphp

<div data-test="bulk-action-bar" x-data="{
    selected: @entangle($wireModel->value()),
    get selectedCount() { return this.selected.length }
}" x-cloak>
    <div
        x-show="selectedCount > 0"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="mb-4 p-3 bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-700 rounded-xl flex justify-between items-center shadow-sm"
    >
        <div class="flex items-center gap-3 px-2">
            <x-mary-icon name="o-check-circle" class="w-5 h-5 text-base-content/70"/>
            <span class="font-semibold text-base-content">{{ $label }}</span>
        </div>

        <div class="flex gap-2">
            <x-mary-button
                icon="o-x-mark"
                class="btn-ghost btn-sm"
                :label="__('Clear')"
                @click="selected = []"
            />
            @if($restoreEvent)
                <div>
                    <x-universal.confirm-action
                        :event="$restoreEvent"
                        :title="$restoreTitle"
                        :text="$restoreText"
                        button-class="btn-success btn-soft btn-sm"
                        icon="o-arrow-path"
                        :button-label="__('Restore')"
                        :buttonDataTest="$restoreDataTest"
                        :confirmDataTest="$confirmRestoreDataTest"
                        modalButtonClass="btn-success btn-soft"
                    />
                </div>
            @endif
            <div>
                <x-universal.confirm-action
                    :event="$event"
                    :title="$confirmTitle"
                    :text="$confirmText"
                    button-class="btn-error btn-soft btn-sm"
                    :icon="$buttonIcon"
                    :button-label="$buttonLabel"
                    :confirmDataTest="$confirmDataTest"
                />
            </div>
        </div>
    </div>
</div>
