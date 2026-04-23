<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GroupUser>
 */
class GroupUserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $group = Group::factory()->create();

        return [
            'group_id' => $group->id,
            'user_id' => User::factory(),
            'role_id' => Role::factory()->for($group),
        ];
    }

    public function forGroup(Group $group): static
    {
        return $this->state(fn () => [
            'group_id' => $group->id,
            'role_id' => Role::factory()->for($group),
        ]);
    }

    public function forUser(User $user): static
    {
        return $this->state(fn () => ['user_id' => $user->id]);
    }

    public function forRole(Role $role): static
    {
        return $this->state(fn () => ['role_id' => $role->id]);
    }
}
