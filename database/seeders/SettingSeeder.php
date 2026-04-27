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
        $settings = [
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
            [
                'key' => 'email_verification_enabled',
                'value' => '1',
                'value_type' => SettingType::BOOL,
                'description' => 'Zda je vyžadováno ověření e-mailu pro přístup k funkcím aplikace',
            ],
            [
                'key' => 'guest_email_verification_enabled',
                'value' => '1',
                'value_type' => SettingType::BOOL,
                'description' => 'Zda musí hosté potvrdit rezervaci e-mailem do 10 minut',
            ],
            [
                'key' => 'reservation_cancel_window',
                'value' => 30,
                'value_type' => SettingType::INT,
                'description' => 'Čas v minutách, kdy uživatelé a hosté již nemohou upravovat nebo smazat rezervaci před jejím začátkem',
            ],
            [
                'key' => 'cleanup_reservations_months',
                'value' => 12,
                'value_type' => SettingType::INT,
                'description' => 'Počet měsíců, po kterých budou staré rezervace trvale smazány',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
