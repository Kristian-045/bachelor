<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationAttendee extends Model
{
    protected $fillable = [
        'capacity_reservation_id',
        'user_id',
        'status',
    ];

    public function capacityReservation(): BelongsTo
    {
        return $this->belongsTo(CapacityReservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
