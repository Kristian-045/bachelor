<?php

namespace App\Policies;

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\ReservationTemplate;
use App\Models\User;

class ReservationTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    public function create(User $user, array $data): bool
    {
        if (!$this->canManageTemplate($user, $data)) {
            return false;
        }

        return $this->checkTypePolicy('create', $user, $data);
    }

    public function showManage(User $user, array $data): bool
    {
        return $this->canManageTemplate($user, $data);
    }

    public function store(User $user, array $data): bool
    {
        if (!$this->canManageTemplate($user, $data)) {
            return false;
        }

        return $this->checkTypePolicy('create', $user, $data);
    }

    public function edit(User $user, ReservationTemplate $template): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    //only updating dates in template
    public function update(User $user, array $data, ReservationTemplate $template): bool
    {
        return $user->canPerform('manage', 'reservation_template');
    }

    public function delete(User $user, ReservationTemplate $template): bool
    {
        if (!$user->canPerform('manage', 'reservation_template')) {
            return false;
        }

        return $this->checkTypePolicy('delete', $user, $template);
    }

    /**
     * Checks type-specific policy if template has a type.
     */
    private function checkTypePolicy(
        string                    $action,
        User                      $user,
        ReservationTemplate|array $template
    ): bool
    {
        $templateData = $template instanceof ReservationTemplate
            ? $template->toArray()
            : $template;

        if (empty($templateData['type'])) {
            return true; // no type = allow
        }

        $typeEnum = ReservationType::tryFrom($templateData['type']);
        if (!$typeEnum) {
            return false;
        }

        if (!$policyClass = $typeEnum->policyClass()) {
            return true; // no policy = allow
        }

        $policy = app($policyClass);

        if (!method_exists($policy, $action)) {
            return true; // policy exists but doesn't restrict this action
        }

        return $policy->{$action}($user, $template);
    }

    private function canManageTemplate(User $user, array $data): bool
    {
        $group = null;

        if (
            isset($data['reserver_type'], $data['reserver_id']) &&
            $data['reserver_type'] === Group::class
        ) {
            $group = Group::find($data['reserver_id']);
        }

        return $user->canPerform('manage', 'reservation_template', $group);
    }
}
