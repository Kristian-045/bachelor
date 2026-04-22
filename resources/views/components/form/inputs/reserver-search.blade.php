@props(['field'])

@php
    $options = $field->getOptions();
@endphp

<div class="reserver-search-container">
    @if($field->isWithLabel())
        <flux:label class="pb-1.5">{{ $field->getLabel() }}</flux:label>
    @endif
    
    <x-mary-choices
        data-test="reserver-search"
        wire:model="{{ $field->getName() }}"
        :options="$options"
        placeholder="{{ __('Search') }} ..."
        debounce="300ms"
        searchable
        search-function="searchReserver"
        single
        clearable
    >
        @scope('item', $item)
        <x-mary-list-item :item="$item" sub-value="type">
            <x-slot:avatar>
                <x-mary-icon :name="$item['icon']" class="bg-base-200 p-2 w-9 h-9 rounded-full"/>
            </x-slot:avatar>
            <x-slot:sub-value>
                <div class="flex flex-col">
                    @if($item['email'])
                        <span class="text-xs text-zinc-400">{{ $item['email'] }}</span>
                    @endif
                    <span class="text-xs text-zinc-500">{{ $item['type'] }}</span>
                </div>
            </x-slot:sub-value>
        </x-mary-list-item>
        @endscope
        
        @scope('selection', $item)
        <span>
            <x-mary-icon :name="$item['icon']" class="w-4 h-4 inline-block mr-1"/>
            {{ $item['name'] }}
        </span>
        @endscope
    </x-mary-choices>
    @error('reservation_data.reserver_type')
        <flux:error :name="'reservation_data.reserver_type'"/>
    @else
        <flux:error :name="'reservation_data.reserver_id'"/>
    @enderror
</div>
