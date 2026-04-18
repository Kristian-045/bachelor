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
        // Use Type:ID format
        $typeShort = match($this->type) {
            \App\Models\User::class => 'User',
            \App\Models\Group::class => 'Group',
            \App\Models\Guest::class => 'Guest',
            default => $this->type
        };

        return [
            'id' => $typeShort . ':' . $this->id,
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

        [$type, $id] = explode(':', $encoded, 2);

        if (!is_numeric($id)) {
            return null;
        }

        // Map short names to FQCNs if necessary
        $type = match($type) {
            'User' => \App\Models\User::class,
            'Group' => \App\Models\Group::class,
            'Guest' => \App\Models\Guest::class,
            default => $type
        };

        if (!class_exists($type)) {
            return null;
        }

        return [
            'id' => (int)$id,
            'type' => $type,
        ];
    }

}
