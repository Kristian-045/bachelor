<?php

namespace Database\Factories;

use App\Models\SportField;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SportField>
 */
class SportFieldFactory extends Factory
{
    protected static array $names = [
        'Volleyball Court',
        'Main Gym',
        'Tennis Court 1',
        'Tennis Court 2',
        'Basketball Court',
        'Soccer Field',
        'Swimming Pool',
        'Fitness Studio',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = array_shift(self::$names) ?? $this->faker->word();

        return [
            'name' => $name,
            'description' => $this->faker->sentences(4, true),
            'capacity' => $this->faker->numberBetween(2, 50),
            'hourly_rate' => $this->faker->numberBetween(1, 15),
            'opening_hours' => [
                ['open' => '08:00', 'close' => '18:00', 'closed' => false],
                ['open' => '08:00', 'close' => '16:00', 'closed' => false],
                ['open' => '08:00', 'close' => '17:00', 'closed' => false],
                ['open' => '08:00', 'close' => '18:00', 'closed' => false],
                ['open' => '08:00', 'close' => '18:00', 'closed' => false],
                ['open' => '08:00', 'close' => '18:00', 'closed' => false],
                ['open' => '08:00', 'close' => '18:00', 'closed' => false],
            ],
            'min_booking_duration' => $this->faker->randomElement([30, 60]),
            'max_booking_duration' => $this->faker->randomElement([60, 120]),
            'contact_information' => [
                'name' => $this->faker->name(),
                'phone' => $this->faker->phoneNumber(),
                'email' => $this->faker->email(),
            ],
            'rules' => $this->faker->sentences(4, true),
        ];
    }
}
