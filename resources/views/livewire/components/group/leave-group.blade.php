<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Services\GroupUserService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Group $group;
    public ?GroupUser $group_user = null;

    public function mount(Group $group): void
    {
        $this->group_user = GroupUser::whereGroupId($group->id)
            ->whereUserId(auth()->id())
            ->first();
    }

    #[On('leave-group')]
    public function leave(GroupUserService $service): void
    {
        $result = $service->destroyUserGroup($this->group_user);
        $this->toast(...$result->toToast());
        $this->redirect(route('group.view', $this->group), navigate: true);
    }
}
?>
<div class="contents">
    @isset($group_user)
        <livewire:components.universal.confirm-action
            event="leave-group"
            :title="__('Leave group')"
            :text="__('Do you really want leave this group?')"
            :button-label="__('Leave group')"
        />
    @endisset
</div>
