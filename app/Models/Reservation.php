<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Reservation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'opening_hours' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function reserver(): MorphTo
    {
        return $this->morphTo();
    }

    public function sportField(): BelongsTo
    {
        return $this->belongsTo(SportField::class);
    }
}
