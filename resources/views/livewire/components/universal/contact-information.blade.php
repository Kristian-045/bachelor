<?php

use Illuminate\Database\Eloquent\Model;
use Livewire\Volt\Component;

new class extends Component {

    public Model $model ;

    public function mount(Model $model)
    {
    }
}
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-4">
    <div class="flex items-center gap-2">
        <flux:icon.user size="sm" variant="outline" class="text-black dark:text-white" />
        <div class="flex flex-col">
            <flux:text size="xs" class="text-zinc-500 dark:text-white/60">{{ __('Contact person') }}</flux:text>
            <flux:text weight="medium" class="text-black dark:text-white">{{ $model->contact_information['name'] ?? '-' }}</flux:text>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <flux:icon.envelope size="sm" variant="outline" class="text-black dark:text-white" />
        <div class="flex flex-col overflow-hidden">
            <flux:text size="xs" class="text-zinc-500 dark:text-white/60">{{ __('Email') }}</flux:text>
            <flux:text weight="medium" class="break-all text-black dark:text-white">{{ $model->contact_information['email'] ?? '-' }}</flux:text>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <flux:icon.phone size="sm" variant="outline" class="text-black dark:text-white" />
        <div class="flex flex-col">
            <flux:text size="xs" class="text-zinc-500 dark:text-white/60">{{ __('Phone number') }}</flux:text>
            <flux:text weight="medium" class="text-black dark:text-white">{{ $model->contact_information['phone'] ?? '-' }}</flux:text>
        </div>
    </div>
</div>
