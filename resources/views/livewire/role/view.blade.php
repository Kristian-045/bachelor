<?php

use App\Models\Group;
use App\Models\Role;
use Livewire\Volt\Component;
use function Livewire\Volt\{mount, state};

state([
    'group' => Group::class,
    'role' => Role::class
]);

mount(function (Group $group, Role $role) {
    $this->group = $group;
    $this->role = $role
});


?>

<div>
    <p>view</p>
</div>
