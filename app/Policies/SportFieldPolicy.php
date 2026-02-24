<?php

namespace App\Policies;

use App\Models\User;

class SportFieldPolicy
{
    public function create(User $user): bool
    {
        return $user->canPerform('manage', 'sport_field');
    }

    public function store(User $user): bool
    {
        return $user->canPerform('manage', 'sport_field');
    }

    public function update(User $user): bool
    {
        return $user->canPerform('manage', 'sport_field');
    }

    public function destroy(User $user): bool
    {
        return $user->canPerform('manage', 'sport_field');
    }
}
