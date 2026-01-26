<?php

namespace App\Policies;

use App\Models\ReservationTemplate;
use App\Models\User;

class ReservationTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    public function create(User $user): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    public function update(User $user, ReservationTemplate $template): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    public function delete(User $user, ReservationTemplate $template): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }
}
