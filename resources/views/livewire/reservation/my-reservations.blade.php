<?php


use App\Models\Group;
use App\Models\User;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Services\GroupService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;
use Mary\Traits\Toast;
use Flux\Flux;

new
#[Layout('components.layouts.sidebar')]
class extends Component {
    use Toast;

    public array $filter_reservers = [];
    public array $template_filter = [];

    public function mount(): void
    {

        $user = auth()->user();
        $groups = app(GroupService::class)->getGroupsForUser($user);

        $this->filter_reservers[] = ['reserver_id' => $user->id, 'reserver_type' => User::class];
        $template_reservers = [User::class . ':' . $user->id];

        foreach ($groups as $group) {
            $this->filter_reservers[] = ['reserver_id' => $group->id, 'reserver_type' => Group::class];
            $template_reservers[] = Group::class . ':' . $group->id;
        }

        $this->template_filter = ['filter' => ['reservers' => $template_reservers]];
    }

    #[Computed]
    public function hasActions(): bool
    {
        return auth()->check(); // In My Reservations, an auth user always has actions
    }

}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('My reservations') }}</flux:heading>

        <div class="flex flex-col gap-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1">
                <livewire:components.calendar.date-picker/>
            </div>

            <x-universal.accordion>
                @if($this->hasActions)
                    <x-universal.accordion.item :title="__('Actions')" open class="">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
                            <livewire:components.reservation.open-reservation-form-button/>
                            <livewire:components.reservation-template.form-modal/>
                            <livewire:components.reservation-template.manage-templates
                                :filter="$this->template_filter"/>
                        </div>
                    </x-universal.accordion.item>
                @endif

                <x-universal.accordion.item :title="__('Filters')" class="">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">

                        <livewire:components.filters.reserver-filter
                            target="update-calendar-filters"
                            filter-key="reservers"
                            :label="__('Reservers')"
                        />

                        <livewire:components.filters.sport-field-filter
                            target="update-calendar-filters"
                            filter-key="sport_fields"
                            :label="__('Sport fields')"
                        />

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('reservation.my-reservation')"
                            icon="x-mark"
                            wire:navigate
                        >
                            {{ __('Clear filters') }}
                        </flux:button>
                    </div>
                </x-universal.accordion.item>
            </x-universal.accordion>
        </div>
    </x-slot:sidebar>
    <x-slot:content>
        <div class="pt-2 md:px-5">
            <livewire:components.calendar.calendar
                :reserver_type="\App\Models\User::class"
                :reserver_id="auth()->user()->id"
                :reservers="$filter_reservers"
            />
        </div>
    </x-slot:content>
</div>

@script
<script>
    document.addEventListener('alpine:initialized', () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('verified') === '1') {
            Flux.toast({
                heading: '{{ __("Váš e-mail byl úspěšně ověřen!") }}',
                variant: 'success',
            });

            // Remove the 'verified' parameter from the URL without refreshing
            const url = new URL(window.location.href);
            url.searchParams.delete('verified');
            window.history.replaceState({}, document.title, url.toString());
        }
    })
</script>
@endscript
