<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CapacityReservation extends Model
{
    protected $fillable = [
        'reservation_id',
        'reservation_template_id',
        'title',
        'max_people',
        'cost',
    ];

    public $timestamps = false;

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function reservationTemplate(): BelongsTo
    {
        return $this->belongsTo(ReservationTemplate::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(ReservationAttendee::class);
    }

    protected function attributes(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->only(['max_people', 'cost'])
        );
    }

}
