<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SportFieldUnavailability extends Model
{
    protected $guarded = ['id'];

    public function sportField(): BelongsTo
    {
        return $this->belongsTo(SportField::class);
    }
}
