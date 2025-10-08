<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Reservation extends Model
{
    protected $guarded = ['id'];

    public function reserver(): MorphTo
    {
        return $this->morphTo();
    }

    public function sportField(): BelongsTo
    {
        return $this->belongsTo(SportField::class);
    }
}
