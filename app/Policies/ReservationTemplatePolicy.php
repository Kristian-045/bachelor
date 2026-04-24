<?php

namespace App\Policies;

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\ReservationTemplate;
use App\Models\User;

class ReservationTemplatePolicy
{
    public function manageAny(User $user): bool
    {
        return $user->canPerform('manage', 'reservation_template') ||
            $user->canPerformOnAnyGroup('manage', 'reservation_template');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ReservationTemplate $template): bool
    {
        if ($user->canPerform('manage', 'reservation_template')) {
            return true;
        }

        if ($template->reserver_type === User::class && (int) $template->reserver_id === $user->id) {
            return true;
        }

        if ($template->reserver_type === Group::class) {
            return $user->canPerform('view', 'group', $template->reserver_id);
        }

        return false;
    }

    public function create(User $user, array $reserver = []): bool
    {
        if ($user->canPerform('manage', 'reservation_template')) {
            return true;
        }

        if (empty($reserver)) {
            return $user->canPerformOnAnyGroup('manage', 'reservation_template');
        }

        return $this->canManageTemplate($user, $reserver);
    }

    public function store(User $user, array $data): bool
    {
        if (! $this->canManageTemplate($user, $data)) {
            return false;
        }

        return $this->checkTypePolicy('store', $user, $data);
    }

    public function edit(User $user, ReservationTemplate $template): bool
    {
        if (! $this->canManageExistingTemplate($user, $template)) {
            return false;
        }

        return $this->checkTypePolicy('edit', $user, $template);
    }

    public function update(User $user, array $data, ReservationTemplate $template): bool
    {
        if (! $this->canManageExistingTemplate($user, $template, $data)) {
            return false;
        }

        return $this->checkTypePolicy('update', $user, $data, $template);
    }

    public function delete(User $user, ReservationTemplate $template): bool
    {
        if (! $this->canManageExistingTemplate($user, $template)) {
            return false;
        }

        return $this->checkTypePolicy('delete', $user, $template);
    }

    public function showManage(User $user, array $reserver = []): bool
    {
        if ($user->canPerform('manage', 'reservation_template')) {
            return true;
        }

        if (empty($reserver)) {
            return $user->canPerformOnAnyGroup('manage', 'reservation_template');
        }

        return $this->canManageTemplate($user, $reserver);
    }

    /**
     * Checks type-specific policy if template has a type.
     */
    private function checkTypePolicy(
        string $action,
        User $user,
        ReservationTemplate|array $template,
        ?ReservationTemplate $oldTemplate = null
    ): bool {
        $templateData = $template instanceof ReservationTemplate
            ? $template->toArray()
            : $template;

        if (empty($templateData['type'])) {
            return true; // no type = allow
        }

        $type = $templateData['type'];
        $typeEnum = $type instanceof ReservationType ? $type : ReservationType::tryFrom($type);
        
        if (! $typeEnum) {
            return true; // invalid type = allow (let validator handle it)
        }

        if (! $policyClass = $typeEnum->policyClass()) {
            return true; // no policy = allow
        }

        $policy = app($policyClass);

        if (! method_exists($policy, $action)) {
            return true; // policy exists but doesn't restrict this action
        }

        return $policy->{$action}($user, $template, $oldTemplate);
    }

    // Global permission OR group permission for the specific group OR user is the reserver.
    private function canManageTemplate(User $user, array $data): bool
    {
        // global permission
        if ($user->canPerform('manage', 'reservation_template')) {
            return true;
        }

        // user is the reserver
        if (
            isset($data['reserver_type'], $data['reserver_id']) &&
            $data['reserver_type'] === User::class &&
            (int) $data['reserver_id'] === $user->id
        ) {
            return true;
        }

        // group-specific permission
        if (
            isset($data['reserver_type'], $data['reserver_id']) &&
            $data['reserver_type'] === Group::class
        ) {
            $groupId = $data['reserver_id'];

            return $user->canPerform('manage', 'reservation_template', $groupId);
        }

        return false;
    }

    // Check permission for an already existing template.
    private function canManageExistingTemplate(
        User $user,
        ReservationTemplate $template,
        ?array $data = null
    ): bool {

        // First check permission for the current template
        if (! $this->canManageTemplate($user, [
            'reserver_type' => $template->reserver_type,
            'reserver_id' => $template->reserver_id,
        ])) {
            return false;
        }

        // If update data changes reserver, validate that too
        if ($data && isset($data['reserver_type'], $data['reserver_id'])) {
            return $this->canManageTemplate($user, $data);
        }

        return true;
    }
}
