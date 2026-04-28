<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Str;
use Flux\Flux;

new class extends Component {
    public string $feedUrl = '';

    public function mount(): void
    {
        $this->updateFeedUrl();
    }

    public function updateFeedUrl(): void
    {
        $this->feedUrl = auth()->user()->getCalendarFeedUrl();
    }

    #[On('regenerate-calendar-token')]
    public function regenerateToken(): void
    {
        $user = auth()->user();
        $user->calendar_token = Str::random(60);
        $user->save();

        $this->updateFeedUrl();
        
        Flux::toast(
            text: __('Calendar link has been regenerated.'),
            variant: 'success',
        );
    }
}; ?>

<div>
    <flux:modal name="export-calendar-modal" class="min-w-[min(100%,450px)]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Export to Calendar') }}</flux:heading>
                <flux:subheading>{{ __('Subscribe to your reservations in your personal calendar.') }}</flux:subheading>
            </div>

            <div class="space-y-4">
                <div class="space-y-2">
                    <flux:label>{{ __('Your iCal Feed URL') }}</flux:label>
                    <div class="flex gap-2">
                        <flux:input 
                            readonly 
                            value="{{ $feedUrl }}" 
                            class="flex-1"
                            x-on:click="$el.select()"
                        />
                        <flux:button 
                            icon="clipboard" 
                            x-on:click="navigator.clipboard.writeText('{{ $feedUrl }}'); $flux.toast({ text: '{{ __('Copied to clipboard') }}', variant: 'success' })"
                        >
                            {{ __('Copy') }}
                        </flux:button>
                    </div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('Anyone with this link can view your reservations. Keep it secure.') }}
                    </p>
                </div>

                <div class="p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-lg border border-zinc-200 dark:border-zinc-700">
                    <flux:heading size="sm" class="mb-2">{{ __('How to add to Google Calendar') }}</flux:heading>
                    <ol class="text-sm text-zinc-600 dark:text-zinc-400 list-decimal list-inside space-y-1">
                        <li>{{ __('Copy the link above.') }}</li>
                        <li>{{ __('Open Google Calendar in your browser.') }}</li>
                        <li>{{ __('On the left, next to "Other calendars", click + then "From URL".') }}</li>
                        <li>{{ __('Paste the link and click "Add calendar".') }}</li>
                    </ol>
                </div>

                <div class="flex justify-between items-center pt-2">
                    <x-universal.confirm-action
                        event="regenerate-calendar-token"
                        :title="__('Regenerate Link')"
                        :text="__('Are you sure? Your old calendar link will stop working immediately.')"
                        :confirmLabel="__('Regenerate')"
                        modalButtonClass="btn-error btn-soft"
                    >
                        <flux:button
                            variant="ghost"
                            size="sm"
                        >
                            {{ __('Regenerate Link') }}
                        </flux:button>
                    </x-universal.confirm-action>
                    
                    <flux:modal.close>
                        <flux:button variant="primary">{{ __('Done') }}</flux:button>
                    </flux:modal.close>
                </div>
            </div>
        </div>
    </flux:modal>
    
    <flux:button 
        icon="calendar-days" 
        x-on:click="$flux.modal('export-calendar-modal').show()"
        variant="ghost"
        class="border border-zinc-200 dark:border-zinc-700 w-full"
    >
        {{ __('Add to calendar') }}
    </flux:button>
</div>
