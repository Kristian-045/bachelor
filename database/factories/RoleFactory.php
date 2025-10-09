<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Permission;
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
            'name'=>$this->faker->word(),
            'group_id'=>Group::inRandomOrder()->first(),
            'description'=>$this->faker->sentence(),
        ];
    }
}
