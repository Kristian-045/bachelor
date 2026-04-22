@php
    use App\Data\FormSectionEnum;
@endphp

@php
    $size = $section->getType() === FormSectionEnum::Main ? 'xl' : 'lg';
@endphp

@if($section->isVisible())
    <div @class([
    'max-w-[930px] w-full mx-auto' => $section->getType() === FormSectionEnum::Main,
    $section->getStyle(),
])>
        @if($section->getHeading())
            <div @class([
            'mb-5' => $size === 'xl',
            'mb-3' => $size === 'lg',
        ])>
                <flux:heading :size="$size">
                    {!! $section->getHeading() !!}
                </flux:heading>
            </div>
        @endif

        <fieldset wire:loading.attr="disabled" wire:target="save, confirmSave" class="contents">
            <div @class([
                $section->getLayoutStyle(),
                'grid md:grid-cols-2 items-start gap-6' => $section->getType() === FormSectionEnum::Main || $section->getLayout() === \App\Data\FormSectionLayoutEnum::Grid ,
                'flex gap-6 items-start' => $section->getLayout() === \App\Data\FormSectionLayoutEnum::Flex,
            ])>
                @foreach($section->getFields() as $field)
                    <x-form.inputs.field :field="$field"/>
                @endforeach

                @if($section->getType() === FormSectionEnum::Main && $section->getButtonText())
                    <div class="flex items-end h-full">
                        <flux:button data-test="create-reservation-button" variant="primary" type="submit" class="w-full">
                            {{ $section->getButtonText() }}
                        </flux:button>
                    </div>
                @endif
            </div>
        </fieldset>
    </div>
@endif
