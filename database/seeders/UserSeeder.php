<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public static array $admin_user = [
        'name' => 'admin',
        'email'=>'admin@gmail.com',
    ];

    public static array $manager = [
        'name' => 'manager',
        'email'=>'manager@gmail.com',
    ];

    public static array $user = [
        'name' => 'user',
        'email'=>'user@gmail.com'
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create(self::$admin_user);
        User::factory()->create(self::$manager);
        User::factory()->create(self::$user);
        User::factory()->count(10)->create();
    }
}
