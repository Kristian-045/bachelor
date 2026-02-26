<?php

use App\Models\Group;
use App\Services\GroupService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Group $group;

    public function mount(Group $group): void
    {
    }

    #[On('delete-group')]
    public function delete(GroupService $service): void
    {
        $result = $service->destroy($this->group);
        $result->redirectTo(route('group.view-all'));
        $this->toast(...$result->toToast());
    }
}
?>
<div>
    <livewire:components.universal.confirm-action
            event="delete-group"
            :title="__('Delete group')"
            :text="__('Do you really want to delete this group?')"
            :button-label="__('Delete group')"
    />
</div>
