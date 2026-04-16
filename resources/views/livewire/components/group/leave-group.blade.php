<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Services\GroupUserService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Group $group;

    #[Computed]
    public function groupUser(): ?GroupUser
    {
        return GroupUser::whereGroupId($this->group->id)
            ->whereUserId(auth()->id())
            ->first();
    }

    #[On('leave-group-refresh')]
    public function refresh()
    {
    }

    #[On('leave-group')]
    public function leave(GroupUserService $service): void
    {
        $result = $service->destroyUserGroup($this->groupUser);
        $this->toast(...$result->toToast());
        $this->redirect(route('group.view', $this->group), navigate: true);
    }
}
?>
<div class="contents">
    @isset($this->groupUser)
        <x-universal.confirm-action
            event="leave-group"
            :title="__('Leave group')"
            :text="__('Do you really want leave this group?')"
            :buttonLabel="__('Leave group')"
        />
    @endisset
</div>
