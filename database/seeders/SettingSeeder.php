<?php

namespace Database\Seeders;

use App\Data\SettingType;
use DB;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            [
                'key' => 'reservation_gen_days',
                'value' => 60,
                'value_type' => SettingType::INT,
                'description' => 'Kolik dní do budoucna se mají generovat rezervace',
            ],
            [
                'key' => 'reservation_user_days',
                'value' => 30,
                'value_type' => SettingType::INT,
                'description' => 'Kolik dní do budoucna mohou uživatelé vytvářet rezervace',
            ],
        ]);
    }
}
