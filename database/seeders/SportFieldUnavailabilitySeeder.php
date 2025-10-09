<?php

namespace Database\Seeders;

use App\Models\SportFieldUnavailability;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SportFieldUnavailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SportFieldUnavailability::factory()->count(20)->create();
    }
}
