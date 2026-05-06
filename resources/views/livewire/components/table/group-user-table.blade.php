<?php

use App\Models\GroupUser;
use App\Queries\GroupQuery;
use App\Queries\GroupUserQuery;
use App\Queries\ReservationQuery;
use App\Services\GroupUserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'user_name', 'direction' => 'desc'];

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

    #[On('confirm-remove-member')]
    public function delete(GroupUser $group_user, GroupUserService $service): void
    {
        $result = $service->destroyUserGroup($group_user);
        $result->dispatch();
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
            <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" data-test="group-user-actions-button-{{$group_user->id}}" />
            <flux:menu>
                <flux:menu.item :href="route('group.view',$group_user->group)"
                                icon="eye" icon:variant="outline">{{__('View')}}</flux:menu.item>
                @can('manage_users',$group_user->group)
                    <x-universal.confirm-action
                        event="confirm-remove-member"
                        :payload="[$group_user->id]"
                        :title="__('Remove member')"
                        :text="__('Are you sure you want to remove this member from the group?')"
                    >
                        <x-slot:button>
                            <flux:menu.item icon="user-minus" icon:variant="outline" variant="danger">{{__('Remove member')}}</flux:menu.item>
                        </x-slot:button>
                    </x-universal.confirm-action>
                @endcan
            </flux:menu>
        </flux:dropdown>
        @endscope

    </x-mary-table>

</div>
