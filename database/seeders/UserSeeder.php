<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public static array $admin_user = [
        'name' => 'admin',
        'email' => 'admin@gmail.com',
    ];

    public static array $manager = [
        'name' => 'manager',
        'email' => 'manager@gmail.com',
    ];

    public static array $user = [
        'name' => 'user',
        'email' => 'user@gmail.com',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()
            ->has(Reservation::factory()->count(4))
            ->hasAttached(Group::find(1), ['role_id' => 1])
            ->create(self::$admin_user);

        User::factory()
            ->has(Reservation::factory()->count(4))
            ->hasAttached(Group::find(1), ['role_id' => 2])
            ->create(self::$manager);

        User::factory()
            ->has(Reservation::factory()->count(4))
            ->hasAttached(Group::find(3), ['role_id' => 1])
            ->create(self::$user);

        User::factory()
            ->has(Reservation::factory()->count(1))
            ->hasAttached(Group::inRandomOrder()->first(), ['role_id' => 1])
            ->count(10)->create();
    }
}
