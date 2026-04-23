<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportField extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'opening_hours' => 'array',
        'contact_information' => 'array',
    ];

    protected function contactInformation(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true) ?: [],
        );
    }

    protected function openingHours(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true) ?: [],
        );
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function reservationTemplates(): HasMany
    {
        return $this->hasMany(ReservationTemplate::class);
    }
}
