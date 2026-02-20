<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ReservationAttendee extends Pivot
{
    protected $table = 'reservation_attendees';

    protected $fillable = [
        'capacity_reservation_id',
        'user_id',
        'status',
    ];

    public function capacityReservation(): BelongsTo
    {
        return $this->belongsTo(CapacityReservation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
