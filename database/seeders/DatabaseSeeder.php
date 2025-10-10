<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SportFieldSeeder::class,
            SportFieldUnavailabilitySeeder::class,
            PermissionSeeder::class,
            GroupSeeder::class,
            UserSeeder::class,
            GuestSeeder::class,
        ]);
    }
}
