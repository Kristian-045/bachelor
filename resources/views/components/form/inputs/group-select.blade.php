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
                <span class="flex items-center justify-center px-2 py-1 rounded-lg border-1 min-w-[60px]
                    transition-all duration-200
                    bg-base-200 border-base-100
                    hover:border-base-300
                    peer-checked:bg-base-300 peer-checked:text-base-100
                    peer-focus:ring-2 peer-focus:ring-offset-1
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
