<?php

use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends component {
    use Toast;

    public array $settings;

    public function mount(): void
    {
        $this->settings = Setting::all()->mapWithKeys(function ($s) {
            return [$s->key => [
                'value' => $s->value,
                'description' => $s->description,
                'type' => $s->value_type,
            ]];
        })->toArray();

    }

    public function update(string $key): void
    {
        $result = app(SettingService::class)->update($key, $this->settings[$key]['value']);
        $this->toast(...$result->toToast());
    }
}
?>

<div class="box-padding space-y-4">
    <flux:heading size="xl" class="pb-4">{{ __('System settings') }}</flux:heading>

    <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        @foreach($settings as $key => $setting)
            <x-card class="p-4 flex flex-col justify-between" :wire:key="'settings-'.$key">
                <div>
                    <flux:heading size="lg">
                        {{ __('settings.' . $key) }}
                    </flux:heading>

                    @if(!empty($setting['description']))
                        <flux:text class="mt-1">
                            {{ $setting['description'] }}
                        </flux:text>
                    @endif
                </div>

                <div class="mt-4">
                    <form wire:submit.prevent="update('{{ $key }}')">
                        <x-mary-input
                            wire:model.defer="settings.{{ $key }}.value"
                            :placeholder="__('Enter value')">
                            <x-slot:append>
                                <x-mary-button :label="__('Edit')" class="join-item "
                                               wire:click="update('{{$key}}')"
                                />
                            </x-slot:append>
                        </x-mary-input>
                    </form>
                </div>
            </x-card>
        @endforeach
    </div>
</div>
