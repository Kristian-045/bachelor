<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportField extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

//    protected $casts =[
//        'is_public' => 'boolean',
//        'contact_information'=>'array',
//    ];
    protected $casts = [
        'opening_hours' => 'array',
        'contact_information' => 'array',
    ];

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
