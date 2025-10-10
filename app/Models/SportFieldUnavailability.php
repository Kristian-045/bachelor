<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SportFieldUnavailability extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function sportField(): BelongsTo
    {
        return $this->belongsTo(SportField::class);
    }
}
