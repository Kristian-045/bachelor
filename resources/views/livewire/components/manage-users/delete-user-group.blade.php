<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use App\Services\GroupUserService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public GroupUser $groupUser;
    public bool $loading = false;

    public function mount(GroupUser $groupUser): void
    {

    }

    public function deleteUserGroup(GroupUserService $service): void
    {
        $result = $service->destroyUserGroup($this->groupUser);
        $this->dispatch('user-group-refresh');
        $this->toast(...$result->toToast());
    }
};
?>

<div>
    <x-mary-button icon="o-trash"
                   wire:click="deleteUserGroup()"
                   spinner
                   x-data="{ disabled: false }"
                   x-on:click="disabled = true"
                   x-bind:disabled="disabled"
    />
</div>
