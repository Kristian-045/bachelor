<?php

namespace Database\Factories;

use App\Models\Permission;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

class PermissionFactory extends Factory
{
    /**
     * This factory is used exclusively for Scribe documentation
     * to provide realistic permission examples from the seeder.
     */
    public function definition(): array
    {
        $allPermissions = array_merge(
            PermissionSeeder::$group_permissions,
            PermissionSeeder::$role_permissions,
            PermissionSeeder::$group_user_permissions,
            PermissionSeeder::$reservation_permissions,
            PermissionSeeder::$capacity_reservation_permissions,
            PermissionSeeder::$unavailability_permissions,
            PermissionSeeder::$reservation_template_permissions,
            PermissionSeeder::$sport_field_permissions,
            PermissionSeeder::$user_permissions,
            PermissionSeeder::$guest_permissions,
            PermissionSeeder::$permissions_permissions,
            PermissionSeeder::$setting_permissions,
        );

        return $this->faker->randomElement($allPermissions);
    }

    /**
     * Override the create method to use firstOrCreate based on 'code'.
     * This prevents unique constraint violations during Scribe's model generation.
     */
    public function create($attributes = [], ?Model $parent = null)
    {
        $definition = $this->definition();
        $code = $attributes['code'] ?? $definition['code'];

        return Permission::firstOrCreate(
            ['code' => $code],
            array_merge($definition, $attributes)
        );
    }
}
