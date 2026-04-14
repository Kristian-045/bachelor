<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->dispatch('update-search-user-table', search: $this->search);
    }

    public function clear(): void
    {
        $this->search = '';
        $this->dispatch('update-search-user-table', search: '');
    }
}
 ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('User management') }}</flux:heading>

    </x-slot:sidebar>

    <x-slot:content>
        <div class="box-padding pt-2">
            <x-card>
                <livewire:components.table.user-table />
            </x-card>
        </div>
    </x-slot:content>
</div>
