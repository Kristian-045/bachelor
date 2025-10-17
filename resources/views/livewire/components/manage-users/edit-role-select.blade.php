<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public GroupUser $groupUser;
    public Collection $roles;
    public int $selectedRoleId;

    public function mount(GroupUser $groupUser): void
    {
        $this->roles = $groupUser->group->roles;
        $this->selectedRoleId = $groupUser->role_id;
    }

    public function updatedSelectedRoleId($value): void
    {
        $this->groupUser->update(['role_id' => $value]);
        $this->success(__('Role updated'));
    }
};
?>
<div>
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
