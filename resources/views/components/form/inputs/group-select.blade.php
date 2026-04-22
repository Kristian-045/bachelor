@props(['field'])

@php
    $options = $field->getOptions();
    $optionValue = $field->getOptionValue();
    $optionLabel = $field->getOptionLabel();
@endphp

<div>
    @if($field->isWithLabel())
        <flux:label class="pb-[10px]">
            {{ $field->getLabel() }}
        </flux:label>
    @endif

    <div class="flex flex-wrap gap-2">
        @foreach($options as $option)
            @php
                $value = is_array($option) ? $option[$optionValue] : $option;
                $label = is_array($option) ? $option[$optionLabel] : $option;
            @endphp

            <label class="cursor-pointer">
                <input
                    type="checkbox"
                    wire:model="{{ $field->getName() }}"
                    value="{{ $value }}"
                    class="sr-only peer"
                    @if($field->isReadonly()) disabled @endif
                >
                <span class="flex items-center justify-center px-2 py-1 rounded-lg border min-w-[60px]
                    transition-all duration-200
                    bg-zinc-100 dark:bg-zinc-800 border-zinc-200 dark:border-zinc-700
                    text-zinc-700 dark:text-zinc-300
                    hover:border-zinc-300 dark:hover:border-zinc-600
                    peer-checked:bg-zinc-800 peer-checked:text-white dark:peer-checked:bg-zinc-100 dark:peer-checked:text-zinc-900
                    peer-checked:border-zinc-800 dark:peer-checked:border-zinc-100
                    peer-focus:ring-2 peer-focus:ring-offset-1 peer-focus:ring-zinc-800 dark:peer-focus:ring-zinc-100
                    peer-disabled:opacity-50 peer-disabled:cursor-not-allowed

                    {{ $field->getStyle() }}"
                >
                    {{ $label }}
                </span>
            </label>
        @endforeach
    </div>
    <flux:error :name="$field->getName()"/>
</div>
