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
    public Collection $roles;
    public int $selectedRoleId;

    public function mount(GroupUser $groupUser, Collection $roles): void
    {
        $this->selectedRoleId = $groupUser->role_id;
    }

    // called automatically when role changes
    public function updatedSelectedRoleId($role_id): void
    {
        $service = app(GroupUserService::class);
        $result = $service->updateRole($this->groupUser, $role_id);
        $this->toast(...$result->toToast());
    }
};
?>
<div class="min-w-30">
    <flux:select
        wire:model.live="selectedRoleId"
        wire:loading.attr="disabled">
        @foreach($roles as $role)
            <flux:select.option :value="$role->id">
                {{$role->name}}
            </flux:select.option>
        @endforeach
    </flux:select>
</div>
