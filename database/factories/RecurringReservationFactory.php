<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\RecurringReservation>
 */
class RecurringReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $reserver = $this->faker->boolean() ?
            User::inRandomOrder()->first() :
            Group::where('is_public', true)->inRandomOrder()->first();

        $start = Carbon::createFromTime(random_int(6, 20), 0, 0);
        $end = $start->copy()->addHours(random_int(1, 4));

        return [
            'sport_field_id' => SportField::inRandomOrder()->first()->id,
            'reserver_id' => $reserver->id,
            'reserver_type' => get_class($reserver),
            'start_time' => $start,
            'end_time' => $end,
            'days_of_week' => [
                $this->faker->boolean(),
                $this->faker->boolean(),
                $this->faker->boolean(),
                $this->faker->boolean(),
                $this->faker->boolean(),
                $this->faker->boolean(),
                $this->faker->boolean(),
            ],
            'is_active' => $this->faker->boolean(),
            'created_by' => 1
        ];
    }
}
