<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Url;

new class extends Component {

    #[Url]
    public string $date = '';

    public function mount(): void
    {
        if ($this->date == ''){
            $this->date = now()->format('Y-m-d');
        }
    }
};
?>

<div x-data="{
        updateUrlDate(date) {
            const url = new URL(window.location);
            url.searchParams.set('date', date);
            window.history.pushState({}, '', url);
            $wire.dispatch('calendar-refresh', { date: date })
        }
    }">

    <x-mary-datetime
        label="{{ __('Select week to show') }}"
        wire:model="date"
        x-on:change="updateUrlDate($event.target.value)"
    />
</div>
