<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\ReservationTemplate;
use App\Models\User;

class ReservationTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    public function showCreate(User $user, array $data): bool
    {
        return $this->canManageTemplate($user, $data);
    }

    public function create(User $user, array $data): bool
    {

        return $this->canManageTemplate($user, $data);
    }

    public function update(User $user, ReservationTemplate $template): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    public function delete(User $user, ReservationTemplate $template): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    private function canManageTemplate(User $user, array $data): bool
    {
        $group = null;
        if (isset($data['reserver_type'], $data['reserver_id'])
            && $data['reserver_type'] === Group::class) {
            $group = Group::find($data['reserver_id']);
        }
        return $user->canPerform('manage', 'reservation_template', $group);
    }
}
