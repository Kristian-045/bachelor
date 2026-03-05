<?php

namespace App\Form\Helpers;

use App\Models\Group;
use App\Models\User;

class ReserverOption
{
    public function __construct(
        public int    $id,
        public string $type,
        public string $label
    )
    {
    }


    // Converts to the array that mary select expects
    public function toSelectArray(): array
    {
        return [
            'id' => $this->id . ':' . $this->type,
            'name' => $this->label,
        ];
    }

    // Factory method for User
    public static function fromUser(User $user): self
    {
        return new self($user->id, User::class, __('You') . ' - ' . $user->name);
    }

    // Factory method for Group
    public static function fromGroup(Group $group): self
    {
        return new self($group->id, Group::class, __('Group') . ' - ' . $group->name);
    }


    public static function decode(string $encoded): ?array
    {
        if (!str_contains($encoded, ':')) {
            return null;
        }

        [$id, $type] = explode(':', $encoded, 2);

        if (!is_numeric($id) || !class_exists($type)) {
            return null;
        }

        return [
            'id' => (int)$id,
            'type' => $type,
        ];
    }

}
