@props([
    'field'
])
@if($field->isVisible())
    @if($field->component() === 'flux:input')
        <flux:input
            data-test="{{ $field->getTestName() }}"
            wire:model="{{ $field->getName() }}"
            :type="$field->getType()"
            :label="$field->getLabel()"
            :placeholder="$field->getPlaceholder()"
            :required="$field->isRequired()"
            :readonly="$field->isReadonly()"
            :step="$field->getStep()"
            {{ $attributes->merge($field->getAttributes()) }}
        />
    @elseif($field->component() === 'file-upload')
        <flux:input
            data-test="{{ $field->getTestName() }}"
            wire:model="{{ $field->getName() }}"
            type="file"
            :label="$field->getLabel()"
            :required="$field->isRequired()"
            :readonly="$field->isReadonly()"
            :class="$field->getStyle()"
            {{ $attributes->merge($field->getAttributes()) }}
        />
    @elseif($field->component() === 'flux:switch')
        <flux:field :class="$field->getStyle() . ' cursor-pointer'">
            @if($field->isWithLabel())
                <flux:label class="pb-2 cursor-pointer">{{$field->getLabel()}}</flux:label>
            @endif
            <flux:switch
                data-test="{{ $field->getTestName() }}"
                wire:model="{{$field->getName()}}"
                :required="$field->isRequired()"
                :readonly="$field->isReadonly()"
                class="cursor-pointer"
                {{ $attributes->merge($field->getAttributes()) }}
            />
            <flux:error name="{{$field->getName()}}"/>
        </flux:field>
    @elseif($field->component() === 'flux:checkbox')
        <flux:field variant="inline" :class="$field->getStyle() . ' cursor-pointer items-start'">
            <flux:checkbox
                data-test="{{ $field->getTestName() }}"
                wire:model="{{ $field->getName() }}"
                :required="$field->isRequired()"
                :readonly="$field->isReadonly()"
                class="cursor-pointer mt-0.5"
                {{ $attributes->merge($field->getAttributes()) }}
            />
            @if($field->isWithLabel())
                <flux:label data-test="{{ $field->getTestName() }}-label" class="cursor-pointer !block leading-relaxed">{!! $field->getLabel() !!}</flux:label>
            @endif
            <flux:error name="{{ $field->getName() }}"/>
        </flux:field>
    @elseif($field->component() === 'flux:textarea')
        <flux:textarea
            data-test="{{ $field->getTestName() }}"
            wire:model="{{ $field->getName() }}"
            :label="$field->getLabel()"
            :placeholder="$field->getPlaceholder()"
            :required="$field->isRequired()"
            :readonly="$field->isReadonly()"
            :class="$field->getStyle()"
            {{ $attributes->merge($field->getAttributes()) }}
        />
    @elseif($field->component() === 'mary-select')

        <div
            x-data="{ value: null }"
            x-init="
            value = $wire.get('{{ $field->getName() }}');
            $watch(() => $wire.get('{{ $field->getName() }}'), v => value = v);"
            class="contents">

            <div class="mary-select-container min-w-25">
                @if($field->isWithLabel())
                    <flux:label class="pb-1.5">{{ $field->getLabel() }}</flux:label>
                @endif
                <x-mary-select
                    data-test="{{ $field->getTestName() }}"
                    x-model="value"
                    wire:model="{{ $field->getName() }}"
                    :options="$field->getOptions()"
                    :option-value="$field->getOptionValue()"
                    :option-label="$field->getOptionLabel()"
                    :icon="$field->getIcon()"
                    :required="$field->isRequired()"
                    :readonly="$field->isReadonly()"
                    {{ $attributes->merge($field->getAttributes()) }}
                />
            </div>
            @foreach($field->getAllConditionalFields() as $expectedValue => $childFields)
                <div x-show="value === @js($expectedValue)" class="contents">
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
    @elseif($field->component() === 'group-select')
        <x-form.inputs.group-select :field="$field"/>
    @elseif($field->component() === 'reserver-search')
        <x-form.inputs.reserver-search :field="$field"/>
    @endif
@endif
