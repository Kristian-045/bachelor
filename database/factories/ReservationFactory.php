<?php

namespace Database\Factories;

use App\Data\ReservationStatus;
use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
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
            ? SportField::factory()->create()->id
            : $this->faker->randomElement(self::$sportFieldIds);

        $start = $this->getStartTime(self::$sportFieldId);
        $end = $start->copy()->addMinutes($this->faker->randomElement([60, 90, 120]));

        self::$lastEndTimes[self::$sportFieldId] = $end;

        return [
            'sport_field_id' => self::$sportFieldId,
            'reserver_type' => User::class,
            'reserver_id' => User::factory(),
            'type' => ReservationType::Normal,
            'status' => ReservationStatus::Confirmed,
            'start_time' => $start,
            'end_time' => $end,
            'total_cost' => random_int(6, 15),
        ];
    }

    private function getStartTime($sportFieldId): Carbon
    {
        $sportField = SportField::findOrFail($sportFieldId);

        $start = self::$lastEndTimes[$sportFieldId] ??
            Carbon::now()->subDays(7)
                ->setMinutes(0)->setSeconds(0);
        // add gap
        $start = $start->addMinutes(30 * $this->faker->numberBetween(0, 10));

        // get opening hours of facility
        $close_hour = $sportField->opening_hours[$start->dayOfWeek]['close'];
        $close_date_time = $start->copy()->setTimeFromTimeString($close_hour);

        if ($start->diffInMinutes($close_date_time, false) < 90) {
            $open_hour = $sportField->opening_hours[$start->addDay()->dayOfWeek]['open'];
            $start = $start->setTimeFromTimeString($open_hour);
        }

        return $start;
    }

    public function forGroup(): static
    {
        return $this->state([
            'reserver_type' => Group::class,
            'reserver_id' => Group::factory(),
        ]);
    }

    public function forSportFields(array $ids): static
    {
        self::$sportFieldIds = $ids;
        return $this;
    }

    public function type(ReservationType $type): static
    {
        return $this->state([
            'type' => $type,
        ]);
    }

    public function unavailability(): static
    {
        return $this->state([
            'type' => ReservationType::Unavailability,
        ]);
    }

    public function capacity(): static
    {
        return $this->state([
            'type' => ReservationType::Capacity,
        ]);
    }

    public function upcoming(): static
    {
        return $this->state(function (array $attributes) {
            $start = now()->addDays(2)->setMinutes(0)->setSeconds(0);
            $end = (clone $start)->addMinutes(90);

            return [
                'start_time' => $start,
                'end_time' => $end,
            ];
        });
    }

    public function past(): static
    {
        return $this->state(function (array $attributes) {
            $start = now()->subDays(2)->setMinutes(0)->setSeconds(0);
            $end = (clone $start)->addMinutes(90);

            return [
                'start_time' => $start,
                'end_time' => $end,
            ];
        });
    }

    public static function resetState(): void
    {
        self::$lastEndTimes = [];
        self::$sportFieldIds = [];
    }

}
