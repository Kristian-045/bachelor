<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
}; ?>

<div class="box-padding py-10 max-w-4xl mx-auto">
    <flux:heading size="xl" class="mb-6">{{ __('legal.privacy_policy') }}</flux:heading>

    <div class="prose dark:prose-invert max-w-none space-y-6 text-zinc-800 dark:text-zinc-200">
        <section>
            <flux:heading size="lg" class="mb-2">1. {{ __('legal.introduction') }}</flux:heading>
            <p>{{ __('legal.privacy_policy_intro') }}</p>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">2. {{ __('legal.data_we_collect') }}</flux:heading>
            <p>{{ __('legal.data_we_collect_desc') ?? __('We collect the following personal information:') }}</p>
            <ul class="list-disc pl-5 mt-2">
                <li>{{ __('legal.name_and_surname') }}</li>
                <li>{{ __('legal.email_address') }}</li>
                <li>{{ __('legal.phone_number') }}</li>
                <li>{{ __('legal.privacy_policy_ip_collection') }}</li>
            </ul>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">3. {{ __('legal.purpose_of_processing') }}</flux:heading>
            <p>{{ __('legal.purpose_of_processing_desc') }}</p>
            <ul class="list-disc pl-5 mt-2">
                <li>{{ __('legal.purpose_reservations') }}</li>
                <li>{{ __('legal.purpose_communication') }}</li>
                <li>{{ __('legal.purpose_auth') }}</li>
                <li>{{ __('legal.purpose_security') }}</li>
                <li>{{ __('legal.purpose_notifications') }}</li>
            </ul>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">4. {{ __('legal.data_retention') }}</flux:heading>
            <p>{{ __('legal.privacy_policy_retention_1') }}</p>
            <p>{{ __('legal.privacy_policy_retention_2') }}</p>
            <p>{{ __('legal.privacy_policy_retention_3') }}</p>
        </section>

        <section>
            <flux:heading size="lg" class="mb-2">5. {{ __('legal.your_rights') }}</flux:heading>
            <p>{{ __('legal.rights_desc') }}</p>
        </section>

        <div class="pt-6 border-t border-zinc-200 dark:border-zinc-700">
            <flux:button :href="route('home')" variant="ghost" icon="arrow-left" wire:navigate>
                {{ __('legal.back_to_home') }}
            </flux:button>
        </div>
    </div>
</div>
