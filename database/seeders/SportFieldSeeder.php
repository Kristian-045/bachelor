<?php

namespace Database\Seeders;

use App\Models\SportField;
use Illuminate\Database\Seeder;

class SportFieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (config('app.env') === 'production') {
            return;
        }

        SportField::factory()->count(8)->create();
    }
}
