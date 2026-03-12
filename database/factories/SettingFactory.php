<?php

namespace Database\Factories;

use App\Data\SettingType;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(SettingType::cases());

        return [
            'key' => 'setting_' . Str::random(8),
            'value_type' => $type,
            'value' => $this->fakeValue($type),
            'description' => $this->faker->optional()->sentence(),
        ];
    }

    private function fakeValue(SettingType $type): string
    {
        return match ($type) {
            SettingType::INT => (string)$this->faker->numberBetween(1, 100),
            SettingType::BOOL => $this->faker->boolean() ? '1' : '0',
            SettingType::DATE => $this->faker->date('Y-m-d'),
            SettingType::STRING => $this->faker->word(),
        };
    }
}
