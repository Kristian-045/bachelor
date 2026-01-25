<?php

namespace App\Policies;

use App\Models\Setting;
use App\Models\User;

class SettingPolicy
{

    public function viewAny(User $user): bool
    {
        return $user->canPerform('manage', 'setting');
    }

    public function edit(User $user, Setting $setting): bool
    {
        return $user->canPerform('manage', 'setting');
    }

    public function update(User $user, string $key): bool
    {
        return $user->canPerform('manage', 'setting');
    }
}
