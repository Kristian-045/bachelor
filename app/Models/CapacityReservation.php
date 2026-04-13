<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CapacityReservation extends Model
{
    use HasFactory;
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

    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'reservation_attendees',
            'capacity_reservation_id',
            'user_id'
        )
        ->using(ReservationAttendee::class)
        ->withTimestamps();
    }

    protected function extensionAttributes(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->only(['max_people', 'cost'])
        );
    }

}
