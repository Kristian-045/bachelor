@php use App\Data\DayOfWeekEnum; @endphp
@props([
/** @var App\Form\Inputs\OpeningHoursInput $field */
    'field'
])

<div class="flex flex-wrap items-center justify-between">
    <flux:heading size="md" class="min-w-15">
        {{__(DayOfWeekEnum::from($field->getDayIndex())->label())}}
    </flux:heading>
    <div class="flex items-center gap-1 sm:gap-2 md-gap-3">
        <flux:text size="lg">{{__('closed')}}:</flux:text>
        <x-form.inputs.field :field="$field->getSwitchInput()"/>
        <div class="flex items-center gap-1 pl-2">
            <div class="md:min-w-20">
                <x-form.inputs.field :field="$field->getStartTimeInput()"/>
            </div>
            <flux:text size="lg">{{__('to')}}</flux:text>
            <div class="md:min-w-20">
                <x-form.inputs.field :field="$field->getEndTimeInput()"/>
            </div>
        </div>
    </div>
</div>
