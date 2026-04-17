<?php


use App\Models\Group;
use App\Models\User;
use App\Services\GroupService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new
#[Layout('components.layouts.sidebar')]
class extends Component {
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

}; ?>

<div>
    <x-slot:sidebar>
        <h1 class="text-2xl first-letter:uppercase pb-4">{{__('My reservations')}}</h1>
        <div class="gap-2 grid lg:grid-cols-1 md:grid-cols-2 items-end">
            <livewire:components.calendar.date-picker/>
            <livewire:components.reservation.open-reservation-form-button/>
            <livewire:components.reservation-template.form-modal/>
            <livewire:components.reservation-template.manage-templates
                :filter="$this->template_filter"/>
            <livewire:components.calendar.filter type="my-reservations"/>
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
