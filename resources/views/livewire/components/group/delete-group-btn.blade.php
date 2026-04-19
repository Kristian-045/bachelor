<?php

use App\Models\Group;
use App\Services\GroupService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component {


    public Group $group;

    #[On('delete-group')]
    public function delete(GroupService $service): void
    {
        $result = $service->destroy($this->group);
        $result->dispatch();
        $this->redirect(route('group.view-all'), navigate: true);
    }
}
?>
<div>
    <x-universal.confirm-action
            event="delete-group"
            :title="__('Delete group')"
            :text="__('Do you really want to delete this group?')"
            :buttonLabel="__('Delete group')"
    />
</div>
