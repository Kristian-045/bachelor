@php use App\Data\DayOfWeekEnum; @endphp
@props([
/** @var App\Form\Inputs\OpeningHoursInput $field */
    'field'
])

<div class="flex items-center justify-between">
    <flux:heading size="md">
        {{__(DayOfWeekEnum::from($field->getDayIndex())->label())}}
    </flux:heading>
    <div class="flex gap-6 items-center">
        <x-form.inputs.field :field="$field->getSwitchInput()"/>
        <div class="flex items-center gap-3">
            <x-form.inputs.field :field="$field->getStartTimeInput()"/>
            <flux:text size="lg">{{__('to')}}</flux:text>
            <x-form.inputs.field :field="$field->getEndTimeInput()"/>
        </div>
    </div>
</div>
