<?php

namespace Database\Factories;

use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word() . ' ' . $this->faker->unique()->randomNumber(),
            'group_id' => Group::factory(),
            'default' => false,
            'description' => $this->faker->sentence(),
        ];
    }

    public function forGroup(Group $group): static
    {
        return $this->state([
            'group_id' => $group->id,
        ]);
    }

    public function default(): static
    {
        return $this->state([
            'default' => true,
        ]);
    }
}

