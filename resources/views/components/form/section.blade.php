@php use App\Data\FormSectionEnum;use App\Data\FormSectionLayoutEnum; @endphp
@props([
    'fields',
    'type',
    'size',
    'heading',
    'button_text',
    'layout'=>FormSectionLayoutEnum::Grid,
    'style'=>'',
    'layout_style'=>''
])
@php
    $size = $type===FormSectionEnum::Main ? 'xl' : 'lg';
@endphp
<div @class([
    'max-w-[930px] w-full mx-auto'=>$type=== FormSectionEnum::Main,
    $style
])>
    @if(isset($heading))
        <div @class([
        'mb-5'=>$size==='xl',
        'mb-3'=>$size==='lg'
        ]) >
            <flux:heading :size="$size">
                {!! $heading !!}
            </flux:heading>
        </div>
    @endif

    <div @class([
        $layout_style,
        'grid md:grid-cols-2 items-start gap-6'=> $type === FormSectionEnum::Main,
        'grid grid-cols-2 items-start gap-6'=> $layout === FormSectionLayoutEnum::Grid && $type != FormSectionEnum::Main,
        'flex gap-6 items-start' => $layout === FormSectionLayoutEnum::Flex
        ])>
        @foreach($fields as $field)
            <x-form.inputs.field :field="$field"/>
        @endforeach
        @if($type === FormSectionEnum::Main)
            <div class="flex items-end h-full">
                <flux:button variant="primary" type="submit" class="w-full">
                    {{$button_text}}
                </flux:button>
            </div>
        @endif
    </div>
</div>
