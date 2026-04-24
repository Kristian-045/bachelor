<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ReservationAttendee extends Pivot
{
    use HasFactory;

    public $incrementing = true;
    public $timestamps = true;

    protected $table = 'reservation_attendees';

    protected $fillable = [
        'capacity_reservation_id',
        'user_id',
    ];

    public function capacityReservation(): BelongsTo
    {
        return $this->belongsTo(CapacityReservation::class);
    }

    public function parentReservation(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->capacityReservation->reservation ?? $this->capacityReservation->reservationTemplate
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
