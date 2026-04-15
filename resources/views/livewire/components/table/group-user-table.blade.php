<?php

use App\Models\GroupUser;
use App\Queries\GroupQuery;
use App\Queries\GroupUserQuery;
use App\Queries\ReservationQuery;
use App\Services\GroupUserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'name', 'direction' => 'desc'];

    public function mount($filter): void
    {
        $this->headers = [
            ['key' => 'group_name', 'label' => __('Group')],
            ['key' => 'user_name', 'label' => __('Member')],
            ['key' => 'role_name', 'label' => __('Role')]
        ];
    }

    public function with(): array
    {
        return [
            'query' => (new GroupUserQuery())
                ->query($this->filter)
                ->with(['user', 'group', 'role'])
                ->withAggregate('user', 'id')
                ->withAggregate('user', 'name')
                ->withAggregate('group', 'id')
                ->withAggregate('group', 'name')
                ->withAggregate('role', 'id')
                ->withAggregate('role', 'name')
                ->orderBy(...array_values($this->sortBy))
                ->paginate(
                    perPage: 7,
                    pageName: 'group-page'
                )
        ];
    }

    public function delete(GroupUser $group_user, GroupUserService $service): void
    {
        $result = $service->destroyUserGroup($group_user);
        $this->toast(...$result->toToast());
    }
}
?>
<div>
    <x-mary-table
        :headers="$headers"
        :sort-by="$sortBy"
        :rows="$query"
        show-empty-text
        :empty-text="__('No records found').'.'"
        with-pagination>

        @scope('cell_group_name', $group_user)
        <flux:link :href="route('group.view',$group_user->group_id)">{{$group_user->group_name}}</flux:link>
        @endscope

        @scope('cell_user_name', $group_user)
        <flux:link :href="route('user.view',$group_user->user_id)">{{$group_user->user_name}}</flux:link>
        @endscope

        @scope('cell_role_name', $group_user)
        <flux:link :href="route('group.role.edit',[$group_user->group_id,$group_user->role_id])">
            {{$group_user->role_name}}
        </flux:link>
        @endscope


        @scope('actions', $group_user)
        <flux:dropdown>
            <x-mary-button icon="o-ellipsis-horizontal" class="btn-sm"></x-mary-button>
            <flux:menu>
                <flux:menu.item :href="route('group.view',$group_user->group)"
                                icon="eye" icon:variant="outline">{{__('View')}}</flux:menu.item>
                @can('manage_users',$group_user->group)
                    <flux:menu.item href="#" wire:click="delete({{$group_user->id}})"
                                    icon="trash" icon:variant="outline" variant="danger">{{__('Remove member')}}</flux:menu.item>
                @endcan
            </flux:menu>
        </flux:dropdown>
        @endscope

    </x-mary-table>

</div>
