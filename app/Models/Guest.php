<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Guest extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function reservations(): MorphMany
    {
        return $this->morphMany(Reservation::class, 'reserver');
    }
}
