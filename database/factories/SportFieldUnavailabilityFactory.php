<?php

namespace Database\Factories;

use App\Models\SportField;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SportFieldUnavailability>
 */
class SportFieldUnavailabilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::today()->addDays(rand(0,7))->addHours(rand(6, 20));
        $duration = $this->faker->randomElement([30, 60, 90]);
        $end = $start->copy()->addMinutes($duration);

        return [
            'sport_field_id'=>SportField::inRandomOrder()->first(),
            'start_time'=>$start,
            'end_time'=>$end,
            'reason'=>$this->faker->sentence(),
        ];
    }
}
