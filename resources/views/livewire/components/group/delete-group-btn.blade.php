<?php

use App\Models\Group;
use App\Services\GroupService;
use Livewire\Volt\Component;

new class extends Component {
    use \Mary\Traits\Toast;

    public Group $group;

    public function mount(Group $group): void
    {
    }

    public function delete(): void
    {
        $result = GroupService::delete($this->group);
        $this->toast(...$result->toToast());
    }
}
?>
<div>
    <x-mary-button :label="__('Delete group')"
                   class="btn-error btn-soft w-full"
                   wire:click="delete()"
    />
</div>
