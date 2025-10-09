<?php

namespace Database\Seeders;

use App\Models\RecurringReservation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecurringReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RecurringReservation::factory()->count(10)->create();
    }
}
