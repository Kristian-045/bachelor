<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    protected static array $lastEndTimes = [];
    protected static array $sportFieldIds = [];
    protected static int $sportFieldId;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        self::$sportFieldId = empty(self::$sportFieldIds)
            ? SportField::inRandomOrder()->first()?->id
            : $this->faker->randomElement(self::$sportFieldIds);

        $start = $this->getStartTime(self::$sportFieldId);
        $end = $start->copy()->addMinutes($this->faker->randomElement([60, 90, 120]));

        self::$lastEndTimes[self::$sportFieldId] = $end;

        return [
            'sport_field_id' => self::$sportFieldId,
            'start_time' => $start,
            'end_time' => $end,
            'total_cost' => random_int(6, 15),
        ];
    }

    private function getStartTime($sportFieldId)
    {
        $sportField = SportField::findOrFail($sportFieldId);

        $start = self::$lastEndTimes[$sportFieldId] ??
            Carbon::now()->subDays(7)
                ->setMinutes(0)->setSeconds(0);
        // add gap
        $start = $start->addMinutes(30 * $this->faker->numberBetween(0, 10));

        // get opening hours of facility
        [$open_hour, $close_hour] =  $sportField->opening_hours[$start->dayOfWeek];
        $close_date_time = $start->copy()->setTimeFromTimeString($close_hour);

        if ($start->diffInMinutes($close_date_time, false) < 90) {
            [$open_hour, $close_hour] = $sportField->opening_hours[$start->addDay()->dayOfWeek];
            $start = $start->setTimeFromTimeString($open_hour);
        }

        return $start;
    }

    public function forSportFields(array $ids): static
    {
        self::$sportFieldIds = $ids;
        return $this;
    }

}
