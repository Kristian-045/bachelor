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
        <flux:label class="pb-2">{{$field->getLabel()}}</flux:label>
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
    <div class="mary-select-container">
        <flux:label class="pb-[5px]">{{ $field->getLabel() }}</flux:label>
        <x-mary-select class="bg-base-200 text-muted mary-input-icon col-span-2"
                       wire:model="{{$field->getName()}}"
                       :option-value="$field->getOptionValue()"
                       :option-label="$field->getOptionLabel()"
                       :options="$field->getOptions()"
                       :icon="$field->getIcon()"/>
    </div>
@elseif($field->component() === 'section')
    <x-form.section :fields="$field->getFields()"
                    :type="$field->getType()"
                    :heading="$field->getHeading()"
                    :class="$field->getStyle()"
                    :layout="$field->getLayout()"
                    :style="$field->getStyle()"
    />
@endif
