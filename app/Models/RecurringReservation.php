<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class RecurringReservation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'days_of_week' => 'array',
    ];

    public function reserver(): MorphTo
    {
        return $this->morphTo();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sportField(): BelongsTo
    {
        return $this->belongsTo(SportField::class);
    }
}
