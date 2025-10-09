<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Guest;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $reserver = collect([
            fn() => User::inRandomOrder()->first(),
            fn() => Group::where('is_public', true)->inRandomOrder()->first(),
            fn() => Guest::inRandomOrder()->first(),
        ])->random()();

        $start = Carbon::today()->addDays(rand(0,7))->addHours(rand(6, 20));
        $duration = $this->faker->randomElement([30, 60, 90]);
        $end = $start->copy()->addMinutes($duration);

        return [
            'sport_field_id'=> SportField::inRandomOrder()->first(),
            'reserver_id'=>$reserver->id,
            'reserver_type'=>get_class($reserver),
            'start_time'=> $start,
            'end_time'=> $end,
            'total_cost'=>random_int(6,15),
        ];
    }
}
