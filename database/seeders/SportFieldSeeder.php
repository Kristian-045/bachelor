<?php

namespace Database\Seeders;

use App\Models\SportField;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SportFieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SportField::factory()->count(10)->create();
    }
}
