<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public static array $admin_user = [
        'name' => 'Admin',
        'email' => 'admin@example.com',
    ];

    public static array $manager = [
        'name' => 'Manager',
        'email' => 'manager@example.com',
    ];

    public static array $user = [
        'name' => 'User',
        'email' => 'user@example.com',
    ];

    public static array $personal= [
        'name' => 'Personal',
        'email' => null,
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        self::$personal['email'] = config('project.personal_mail');
        User::factory()
            ->withoutTwoFactor()
            ->has(Reservation::factory()->count(4))
            ->hasAttached(Group::find(1), ['role_id' => 1])
            ->create(self::$personal);

        User::factory()
            ->withoutTwoFactor()
            ->has(Reservation::factory()->count(4))
            ->hasAttached(Group::find(1), ['role_id' => 1])
            ->create(self::$admin_user);

        if (config('app.env') === 'production') {
            return;
        }

        User::factory()
            ->withoutTwoFactor()
            ->has(Reservation::factory()->count(4))
            ->hasAttached(Group::find(1), ['role_id' => 2])
            ->create(self::$manager);

        User::factory()
            ->withoutTwoFactor()
            ->has(Reservation::factory()->count(4))
            ->hasAttached(Group::find(3), ['role_id' => Group::find(3)->roles->first()->id])
            ->create(self::$user);

        User::factory()
            ->withoutTwoFactor()
            ->has(Reservation::factory()->count(1))
            ->count(10)
            ->create()
            ->each(function ($user) {
                $group = Group::inRandomOrder()->with('roles')->first();
                $roleId = $group->roles->random()->id;
                $user->groups()->attach($group->id, ['role_id' => $roleId]);
            });
    }
}
