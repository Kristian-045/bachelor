<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportField extends Model
{
    protected $guarded = ['id'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function recurringReservations(): HasMany
    {
        return $this->hasMany(RecurringReservation::class);
    }

    public function unavailabilities(): HasMany
    {
        return $this->hasMany(SportFieldUnavailability::class);
    }
}
