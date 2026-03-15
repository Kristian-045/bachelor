<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class GuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (config('app.env') === 'production') {
            return;
        }

        Guest::factory()
            ->has(Reservation::factory()->count(2))
            ->count(10)->create();
    }
}
