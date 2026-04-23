<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Unavailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'reservation_template_id',
        'reason',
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

    protected function extensionAttributes(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->only(['reason'])
        );
    }
}
