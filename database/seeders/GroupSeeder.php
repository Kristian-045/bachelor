<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public static $admin_group = [
        'name' => 'admins',
        'is_public' => false,
    ];

    public static $manager_group = [
        'name' => 'Managers',
        'is_public' => false,
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Group::factory()->create(self::$admin_group);
        Group::factory()->create(self::$manager_group);
        Group::factory()->create(['name' => 'Volleyball club']);
        Group::factory()->create(['name' => 'Football club']);
        Group::factory()->create(['name' => 'Tennis club']);
        Group::factory()->create(['name' => 'Basketball club']);
        Group::factory()->create(['name' => 'Youth', 'parent_id' => 4]);
    }
}
