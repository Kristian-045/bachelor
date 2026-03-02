<?php

use App\Models\Group;
use App\Services\GroupService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Group $group;

    #[On('delete-group')]
    public function delete(GroupService $service): void
    {
        $result = $service->destroy($this->group);
        $this->toast(...$result->toToast());
        $this->redirect(route('group.view-all'), navigate: true);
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
