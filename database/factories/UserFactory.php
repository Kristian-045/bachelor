<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify(
                fake()->randomElement([
                    '+421 ### ### ###',
                    '+420 ### ### ###',
                    '#### ### ###',
                    '### ### ###',
                ])
            ),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'two_factor_secret' => Str::random(10),
            'two_factor_recovery_codes' => Str::random(10),
            'two_factor_confirmed_at' => now(),
        ];
    }

    /**
     * Set up groups for the user.
     */
    public function withGroups(int $count = 1): static
    {
        return $this->hasAttached(
            Group::factory(),
            function (User $user, Group $group) {
                return ['role_id' => Role::factory()->create(['group_id' => $group->id])->id];
            },
            'groups'
        );
    }

    /**
     * Set up roles for the user.
     */
    public function withRoles(int $count = 1): static
    {
        return $this->hasAttached(
            Role::factory(),
            function (User $user, Role $role) {
                return ['group_id' => $role->group_id];
            },
            'roles'
        );
    }

    /**
     * Set up relations for Scribe documentation generation.
     */
    public function withScribeRelations(): static
    {
        return $this->afterCreating(function (User $user) {
            $group = Group::factory()->create();
            $role = Role::factory()->create(['group_id' => $group->id]);
            $user->groups()->attach($group->id, ['role_id' => $role->id]);
            $user->load(['groups', 'roles']);
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the model does not have two-factor authentication configured.
     */
    public function withoutTwoFactor(): static
    {
        return $this->state(fn (array $attributes) => [
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);
    }
}
