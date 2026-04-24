<?php

namespace Database\Factories;

use App\Models\CapacityReservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationAttendeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'capacity_reservation_id' => CapacityReservation::factory(),
            'user_id' => User::factory(),
        ];
    }
}
