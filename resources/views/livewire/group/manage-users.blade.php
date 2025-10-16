<?php

use App\Models\Group;
use Livewire\Volt\Component;
use function Livewire\Volt\{mount, state};

state([
    'group' => Group::class,
    'users' => null,
]);

mount(function () {
    $this->users = $this->group->users;
});

?>

<flux:modal name="manage-users" class="md:w-[90%] max-w-screen">
    <div class="space-y-6">
        <flux:heading size="xl">{{__('Users')}}</flux:heading>
        <livewire:group-user-table :groupId="$group->id"/>
    </div>
</flux:modal>

