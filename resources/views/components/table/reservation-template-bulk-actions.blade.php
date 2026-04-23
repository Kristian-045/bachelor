@props([
    'deleteEvent',
    'deleteWithReservationsEvent',
    'label' => __('Selected reservation templates'),
])

@php
    $wireModel = $attributes->wire('model');
@endphp

<div x-data="{
    selected: @entangle($wireModel->value()),
    get selectedCount() { return this.selected.length }
}" x-cloak>
    <div
        data-test="bulk-action-bar"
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

            <div>
                <x-universal.confirm-action
                    :event="$deleteEvent"
                    :title="__('Delete templates')"
                    :text="__('Are you sure you want to delete selected templates?')"
                    button-class="btn-error btn-soft btn-sm"
                    icon="o-trash"
                    :button-label="__('Delete')"
                    buttonDataTest="bulk-delete-button"
                    confirmDataTest="confirm-bulk-delete-button"
                />
            </div>

            <div>
                <x-universal.confirm-action
                    :event="$deleteWithReservationsEvent"
                    :title="__('Delete templates with reservations')"
                    :text="__('Are you sure you want to delete selected templates and ALL their reservations?')"
                    button-class="btn-error btn-soft btn-sm"
                    icon="o-trash"
                    :button-label="__('Delete with reservations')"
                    buttonDataTest="bulk-delete-with-reservations-button"
                    confirmDataTest="confirm-bulk-delete-with-reservations-button"
                />
            </div>
        </div>
    </div>
</div>
