<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapacityReservation extends Model
{
    protected $fillable = [
        'reservation_id',
        'reservation_template_id',
        'max_people',
        'cost',
    ];

    public $timestamps = false;

     public function reservation(): BelongsTo
     {
        return $this->belongsTo(Reservation::class);
    }

    public function reservationTemplate(): BelongsTo{
         return $this->belongsTo(ReservationTemplate::class);
    }

    //todo add attendees
}
