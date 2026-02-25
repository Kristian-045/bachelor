<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'group_id' => Group::factory(),
            'description' => $this->faker->sentence(),
        ];
    }

    public function forGroup(Group $group): static
    {
        return $this->state([
            'group_id' => $group->id,
        ]);
    }

}
