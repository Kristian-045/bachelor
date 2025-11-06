<?php

namespace App\Services;

use App\Models\Guest;

class GuestService extends BaseService
{
    public static function create(array $data)
    {
        return Guest::create($data);
    }

}
