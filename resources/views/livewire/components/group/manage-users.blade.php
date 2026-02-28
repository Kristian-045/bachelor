<?php

use App\Livewire\Traits\WithSorting;
use App\Models\Group;
use App\Queries\GroupUserQuery;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination, WithSorting;

    public Group $group;
    public array $headers;
    public array $sortBy = ['column' => 'user.name', 'direction' => 'asc'];
    public Collection $roles;
    public bool $manageUsersModal = false;
    public array $queryParams = [];

    public function mount(Group $group): void
    {
        $this->group = $group;
        $this->roles = $group->roles()->get();

        $this->headers = [
            ['key' => 'user.name', 'label' => __('User name')],
            ['key' => 'user.email', 'label' => __('User email')],
            ['key' => 'role.name', 'label' => __('Role'), 'sortable' => false],
        ];

        $this->queryParams = [
            'filter' => ['group_id' => $group->id]
        ];

    }

    #[On('user-group-refresh')]
    public function with(): array
    {
        return [
            'groupUsers' => $this->getGroupUsers()
        ];
    }

    public function getGroupUsers(): LengthAwarePaginator
    {
        $this->queryParams['sort'] = $this->getSortParameter();

        return (new GroupUserQuery())
            ->query($this->queryParams)
            ->with(['role', 'user'])
            ->paginate(7);
    }
};
?>
<div class="">
    <flux:button class="w-full cursor-pointer" @click="$wire.manageUsersModal = true">
        {{__('Manage users')}}
    </flux:button>

    <x-mary-modal wire:model="manageUsersModal" without-trap-focus
                  box-class="md:w-[1000px] max-w-200!">
        <div class="space-y-6 min-h-100" x-data="{ showCreateForm: false }">
            <flux:heading size="xl">{{__('Users in group')}}</flux:heading>

            <livewire:components.manage-users.create-user-group :group="$group"/>

            <x-mary-table :headers="$headers" :rows="$groupUsers" :sort-by="$sortBy" with-pagination>
                @scope('cell_role.name', $row, $roles)
                <livewire:components.manage-users.edit-role-select
                    :groupUser="$row"
                    :roles="$roles"
                    :key="'manage-users-role-'.$row->id"/>
                @endscope

                @scope('actions', $row)
                <livewire:components.manage-users.delete-user-group
                    :groupUser="$row"
                    :key="'manage-users-delete-'.$row->id"/>
                @endscope
            </x-mary-table>
        </div>
    </x-mary-modal>
</div>
