<?php

use App\Models\Guest;

function defaultGuestData(array $overrides = []): array
{
    return array_merge(Guest::factory()->make()->toArray(), $overrides);
}
