<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Group>
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'description' => $this->faker->text(),
            'contact_information' => [
                'name' => $this->faker->name(),
                'phone' => $this->faker->phoneNumber(),
                'email' => $this->faker->email(),
            ],
            'created_by' => null,
            'is_public' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Set up relations for Scribe documentation generation.
     */
    public function withScribeRelations(): static
    {
        return $this->afterCreating(function (\App\Models\Group $group) {
            $role = \App\Models\Role::factory()->create(['group_id' => $group->id]);
            $user = \App\Models\User::factory()->create();
            $group->users()->attach($user->id, ['role_id' => $role->id]);
            $group->load(['users', 'roles']);
        });
    }
}
