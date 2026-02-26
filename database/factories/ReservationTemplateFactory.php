<?php

namespace Database\Factories;

use App\Data\ReservationType;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReservationTemplate>
 */
class ReservationTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::createFromTime(random_int(6, 20), 0, 0);
        $end = $start->copy()->addHours(random_int(1, 4));

        return [
            'sport_field_id' => SportField::inRandomOrder()->first()?->id ?? SportField::factory()->create()->id,
            'start_time' => $start,
            'end_time' => $end,
            'from_date' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'until_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'type' => $this->faker->randomElement(ReservationType::cases())->value,
            'days_of_week' => array_map(fn() => $this->faker->boolean(), range(1, 7)),
        ];
    }
}
