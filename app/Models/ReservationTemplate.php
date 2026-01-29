<?php

namespace App\Models;

use App\Data\ReservationType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ReservationTemplate extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'days_of_week' => 'array',
        'type' => ReservationType::class,
        'from_date' => 'date',
        'until_date' => 'date',
        'generated_until_date' => 'date',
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

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /* =======================
     | Extensions
     ======================= */

    public function capacity(): HasOne
    {
        return $this->hasOne(CapacityReservation::class);
    }

    public function unavailability(): HasOne
    {
        return $this->hasOne(Unavailability::class);
    }
}
