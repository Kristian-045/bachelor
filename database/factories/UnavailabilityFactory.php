<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\Unavailability;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnavailabilityFactory extends Factory
{
    protected $model = Unavailability::class;

    public function definition(): array
    {
        return [
            'reservation_id' => null,
            'reservation_template_id' => null,
            'reason' => $this->faker->optional()->sentence(3),
        ];
    }

    /**
     * Link this unavailability to a specific reservation.
     */
    public function forReservation(Reservation $reservation): static
    {
        return $this->state([
            'reservation_id' => $reservation->id,
        ]);
    }

    /**
     * Link this unavailability to a specific reservation template.
     */
    public function forTemplate(ReservationTemplate $template): static
    {
        return $this->state([
            'reservation_template_id' => $template->id,
        ]);
    }
}
