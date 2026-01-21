<?php

namespace App\Data;

enum ReservationType
{
    case Normal;
    case Capacity;
    case Unavailability;
}
