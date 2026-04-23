<?php

namespace App\Support;

class ReservationSqlHelper
{
    public static function getDayOfWeekExpression(string $driver): string
    {
        return match ($driver) {
            'mysql' => 'DAYOFWEEK(start_time) - 1',
            'pgsql' => 'EXTRACT(DOW FROM start_time)',
            'sqlite' => "strftime('%w', start_time)",
            default => throw new \InvalidArgumentException("Unsupported driver: {$driver}"),
        };
    }

    public static function getTimeFormatExpression(string $column, string $driver): string
    {
        return match ($driver) {
            'mysql' => "DATE_FORMAT($column, '%H:%i')",
            'pgsql' => "to_char($column, 'HH24:MI')",
            'sqlite' => "strftime('%H:%M', $column)",
            default => throw new \InvalidArgumentException("Unsupported driver: {$driver}"),
        };
    }
}
