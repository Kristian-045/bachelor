@props([
    'field'
])

@if($field->component() === 'flux:input')
    <flux:input
        type="{{ $field->getType() }}"
        name="{{ $field->getName() }}"
        label="{{ $field->getLabel() }}"
        wire:model="{{ $field->getName() }}"
        :required="$field->isRequired()"
        :readonly="$field->isReadonly()"
    />
@endif
@if($field->component() === 'section')
    <x-form.section :fields="$field->getFields()"
                    :type="$field->getType()"
                    :heading="$field->getHeading()"/>
@endif
