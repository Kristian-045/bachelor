<?php

namespace App\Data;

enum ReservationType
{
    case Normal;
    case Capacity;
    case Unavailability;

    public static function options(): array
    {
        return array_map(static fn(self $case) => [
            'value' => $case->name,
            'label' => __('reservation_'.$case->name),
        ], self::cases());
    }
}
