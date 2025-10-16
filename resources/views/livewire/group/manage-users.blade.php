<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component {

    public Group $group;
    public Collection $groupUsers;
    public array $headers;
    public array $sortBy;
    public Collection $roles;

    public bool $manageUsersModal = false;

    public function mount(Group $group): void
    {
        $this->groupUsers = $group->groupUsers;
        $this->headers = [
            ['key' => 'user.name', 'label' => __('User name')],
            ['key' => 'user.email', 'label' => __('User email')],
            ['key' => 'role.name', 'label' => __('Role')],
        ];
        $this->sortBy = ['column' => 'name', 'direction' => 'asc'];
    }

    protected $listeners = ['groupUserDeleted'];

    #[On('user-group-deleted')]
    public function loadGroupUsers(): void
    {
        $this->groupUsers = $this->group->groupUsers()->get();
    }

};
?>
<div class="inline-block">
    <flux:button @click="$wire.manageUsersModal = true">
        {{__('Manage users')}}
    </flux:button>
    <x-mary-modal wire:model="manageUsersModal" box-class="md:w-[1000px] max-w-200!">
        <div class="space-y-6">
            <flux:heading size="xl">{{__('Users')}}</flux:heading>
            <x-mary-table :headers="$headers" :rows="$groupUsers" :sort-by="$sortBy">

                @scope('cell_role.name',$row)
                <livewire:components.tables.edit-role-select
                    :groupUser="$row"
                    :key="uniqid('', true)"/>
                @endscope
                @scope('actions', $row)
                <livewire:components.tables.delete-user-group
                    :groupUser="$row"
                    :key="uniqid('', true)"/>
                @endscope

            </x-mary-table>
        </div>
    </x-mary-modal>
</div>
