<?php

namespace Database\Factories;

use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class CapacityReservationFactory extends Factory
{
    protected $model = CapacityReservation::class;

    public function definition(): array
    {
        return [
            'reservation_id' => Reservation::factory()->capacity(),
            'reservation_template_id' => null,
            'title' => $this->faker->optional()->sentence(3),
            'max_people' => $this->faker->numberBetween(5, 30),
            'cost' => $this->faker->randomFloat(2, 0, 50),
        ];
    }

    public function forReservation(Reservation $reservation): static
    {
        return $this->state([
            'reservation_id' => $reservation->id,
        ]);
    }

    public function withMaxPeople(int $max): static
    {
        return $this->state([
            'max_people' => $max,
        ]);
    }
}
