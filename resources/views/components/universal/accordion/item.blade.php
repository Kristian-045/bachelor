@props(['open' => false, 'title' => null])

<div x-data="{ open: @js($open) }" {{ $attributes->class(['border-b border-zinc-200 dark:border-zinc-700']) }}>
    <button @click="open = !open" class="flex items-center justify-between w-full py-2 text-left select-none group">
        @if($title)
            <flux:heading size="lg">{{ $title }}</flux:heading>
        @else
            <div>{{ $heading }}</div>
        @endif

        <flux:icon.chevron-down
            size="base"
            class="text-zinc-400 transition-transform duration-200 {{ $open ? 'rotate-180' : '' }}"
            ::class="open ? 'rotate-180' : ''"
        />
    </button>

    <div
        x-show="open"
        x-collapse
        @if(!$open) x-cloak @endif
        @style(['display: none' => !$open])
    >
        <div {{ $attributes->merge(['class' => 'pb-4']) }}>
            {{ $slot }}
        </div>
    </div>
</div>

