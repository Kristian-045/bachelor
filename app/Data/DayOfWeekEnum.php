<?php

namespace App\Data;

enum DayOfWeekEnum: int
{
    case Sunday = 0;
    case Monday = 1;
    case Tuesday = 2;
    case Wednesday = 3;
    case Thursday = 4;
    case Friday = 5;
    case Saturday = 6;

    public function label(): string
    {
        return match ($this) {
            self::Sunday => 'Sunday',
            self::Monday => 'Monday',
            self::Tuesday => 'Tuesday',
            self::Wednesday => 'Wednesday',
            self::Thursday => 'Thursday',
            self::Friday => 'Friday',
            self::Saturday => 'Saturday',
        };
    }

    public static function fromShortLabel(string $short): ?self
    {
        return match (strtolower($short)) {
            'sun' => self::Sunday,
            'mon' => self::Monday,
            'tue' => self::Tuesday,
            'wed' => self::Wednesday,
            'thu' => self::Thursday,
            'fri' => self::Friday,
            'sat' => self::Saturday,
            default => null,
        };
    }
}
