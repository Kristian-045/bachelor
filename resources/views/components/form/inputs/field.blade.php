@props([
    'field'
])

@if($field->component() === 'flux:input')
    <flux:input
        wire:model="{{ $field->getName() }}"
        :type="$field->getType()"
        :label="$field->getLabel()"
        :placeholder="$field->getPlaceholder()"
        :required="$field->isRequired()"
        :readonly="$field->isReadonly()"
        :class="$field->getStyle()"
    />
@elseif($field->component() === 'file-upload')
    <flux:input
        wire:model="{{ $field->getName() }}"
        type="file"
        :label="$field->getLabel()"
        :required="$field->isRequired()"
        :class="$field->getStyle()"
    />
@elseif($field->component() === 'flux:switch')
    <flux:field :class="$field->getStyle()">
        @if($field->isWithLabel())
            <flux:label class="pb-2">{{$field->getLabel()}}</flux:label>
        @endif
        <flux:switch wire:model="{{$field->getName()}}"/>
    </flux:field>
@elseif($field->component() === 'flux:textarea')
    <flux:textarea
        wire:model="{{ $field->getName() }}"
        :label="$field->getLabel()"
        :placeholder="$field->getPlaceholder()"
        :class="$field->getStyle()"
    />
@elseif($field->component() === 'mary-select')

    <div x-data="{ value: @entangle($field->getName()) }"
         class="contents">
        <div class="mary-select-container">
            @if($field->isWithLabel())
                <flux:text class="pb-[7px] text-white font-medium">{{ $field->getLabel() }}</flux:text>
            @endif
            <x-mary-select
                class="bg-base-200 text-muted mary-input-icon col-span-2"
                x-model="value"
                wire:model="{{ $field->getName() }}"
                :options="$field->getOptions()"
                :option-value="$field->getOptionValue()"
                :option-label="$field->getOptionLabel()"
                :icon="$field->getIcon()"
            />

        </div>
        @foreach($field->getAllConditionalFields() as $expectedValue => $childFields)
            <div x-show="value === '{{ $expectedValue }}'">
                @foreach($childFields as $childField)
                    <x-form.inputs.field :field="$childField"/>
                @endforeach
            </div>
        @endforeach
    </div>
@elseif($field->component() === 'section')
    <x-form.section :section="$field"/>
@elseif($field->component() === 'opening-hours-input')
    <x-form.inputs.opening-hours :field="$field"/>
@endif
