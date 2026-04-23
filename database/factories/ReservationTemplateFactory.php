<?php

namespace Database\Factories;

use App\Data\ReservationType;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use App\Models\User;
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
            'title' => $this->faker->sentence(3),
            'sport_field_id' => SportField::inRandomOrder()->first()?->id ?? SportField::factory()->create()->id,
            'reserver_type' => User::class,
            'reserver_id' => User::factory(),
            'start_time' => $start,
            'end_time' => $end,
            'from_date' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'until_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'type' => $this->faker->randomElement(ReservationType::cases())->value,
            'days_of_week' => $this->faker->randomElements(['0', '1', '2', '3', '4', '5', '6'], random_int(1, 7)),
            'generated_until_date' => null,
        ];
    }

    public function forDays(array $days): static
    {
        return $this->state([
            'days_of_week' => array_map('strval', $days),
        ]);
    }

    public function withDates(?string $from = null, ?string $until = null): static
    {
        return $this->state([
            'from_date' => $from,
            'until_date' => $until,
        ]);
    }
}
