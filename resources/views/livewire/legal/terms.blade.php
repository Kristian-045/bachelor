<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
}; ?>

<div class="box-padding py-10 max-w-4xl mx-auto">
    <flux:heading size="xl" class="mb-6">{{ __('legal.terms_and_conditions') }}</flux:heading>

    <div class="prose dark:prose-invert max-w-none space-y-6 text-zinc-800 dark:text-zinc-200">
        <section>
            <flux:heading size="lg" class="mb-2">1. {{ __('legal.introduction') }}</flux:heading>
            <p>{{ __('legal.acceptance_of_terms_desc') }}</p>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">2. {{ __('legal.reservations_and_cancellations') ?? __('Reservations and Cancellations') }}</flux:heading>
            <p>{{ __('legal.reservations_cancellations_desc') }}</p>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">3. {{ __('legal.user_accounts') ?? __('User Accounts') }}</flux:heading>
            <p>{{ __('legal.user_accounts_desc') }}</p>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">4. {{ __('legal.liability') ?? __('Liability') }}</flux:heading>
            <p>{{ __('legal.liability_desc') }}</p>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">5. {{ __('legal.changes_to_terms') ?? __('Changes to Terms') }}</flux:heading>
            <p>{{ __('legal.changes_to_terms_desc') }}</p>
        </section>

        <div class="pt-6 border-t border-zinc-200 dark:border-zinc-700">
            <flux:button :href="route('home')" variant="ghost" icon="arrow-left" wire:navigate>
                {{ __('legal.back_to_home') }}
            </flux:button>
        </div>
    </div>
</div>
