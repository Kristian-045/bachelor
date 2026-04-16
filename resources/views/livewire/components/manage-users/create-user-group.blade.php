<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\User;
use App\Services\GroupUserService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    // Selected option
    public ?array $user_searchable_ids = [];
    // Options list
    public Collection $usersSearchable;

    public Group $group;

    public function mount(Group $group)
    {
        $this->search();
    }

    public function search(string $value = '')
    {
        $selectedOptions = User::whereIn('id', $this->user_searchable_ids)->get();

        $this->usersSearchable = User::whereDoesntHave('groups', function ($query) {
            $query->where('groups.id', $this->group->id);
        })->where(function ($query) use ($value) {
            $query->where('name', 'like', "%$value%")
                ->orWhere('email', 'like', "%$value%");
        })->take(5)
            ->orderBy('name')
            ->get()
            ->merge($selectedOptions);
    }

    public function attachUsers(GroupUserService $service): void
    {
        $result = $service->attachUsers($this->group, $this->user_searchable_ids);

        if (in_array(auth()->id(), $this->user_searchable_ids)){
            $this->dispatch('leave-group-refresh');
        }
        $this->user_searchable_ids = [];
        $this->dispatch('user-group-refresh');
        // calling toast
        $this->toast(...$result->toToast());

        $this->search();
    }
}
?>
<div class="">
    @can('manage_users',$group)
        <flux:text class="pb-2"> {{__('Add users to group')}}</flux:text>
        <x-mary-choices
            class="w-full"

            wire:model="user_searchable_ids"
            :options="$usersSearchable"
            option-label="name"
            option-sub-label="email"
            :placeholder="__('Search ...')"
            searchable
            :no-autofocus="true"
        >
            <x-slot:append>
                <x-mary-button wire:click="attachUsers()"
                               :label="__('Append')" icon="o-plus" class="join-item "/>
            </x-slot:append>
        </x-mary-choices>
    @endcan
</div>

