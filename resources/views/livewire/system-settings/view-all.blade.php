<?php

use App\Models\Setting;
use App\Services\SettingService;
use App\Data\SettingType;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Volt\Component;

new class extends component {


    public array $settings;

    public function mount(): void
    {
        $this->settings = Setting::all()->mapWithKeys(function ($s) {
            $value = $s->value;
            if ($s->value_type === SettingType::BOOL) {
                $value = (bool)$value;
            }

            return [$s->key => [
                'value' => $value,
                'description' => $s->description,
                'type' => $s->value_type->value,
            ]];
        })->toArray();

    }

    public function update(string $key): void
    {
        $setting = Setting::where('key', $key)->firstOrFail();
        $result = app(SettingService::class)->update($setting, $this->settings[$key]['value']);
        $result->dispatch();
    }
}
?>

<div class="box-padding space-y-4">
    <flux:heading size="xl" class="pb-4">{{ __('System settings') }}</flux:heading>

    <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        @foreach($settings as $key => $setting)
            <x-card class="p-4 flex flex-col justify-between" :wire:key="'settings-'.$key">
                <div class="flex-1">
                    <flux:heading size="lg">
                        {{ __('settings.' . $key) }}
                    </flux:heading>

                    @if(!empty($setting['description']))
                        <flux:text class="mt-1">
                            {{ $setting['description'] }}
                        </flux:text>
                    @endif
                </div>

                <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-700/50">
                    @if($setting['type'] === SettingType::BOOL->value)
                        <div class="flex pb-3 pt-2">
                            <flux:switch
                                wire:model="settings.{{ $key }}.value"
                                wire:change="update('{{ $key }}')"
                                data-test="setting-switch-{{ $key }}"
                            />
                        </div>
                    @else
                        <form wire:submit.prevent="update('{{ $key }}')">
                            <x-mary-input
                                wire:model.defer="settings.{{ $key }}.value"
                                :placeholder="__('Enter value')"
                                data-test="setting-input-{{ $key }}">
                                <x-slot:append>
                                    <x-mary-button :label="__('Edit')" class="join-item"
                                                   wire:click="update('{{$key}}')"
                                                   data-test="setting-button-{{ $key }}"
                                    />
                                </x-slot:append>
                            </x-mary-input>
                        </form>
                    @endif
                </div>
            </x-card>
        @endforeach
    </div>
</div>
