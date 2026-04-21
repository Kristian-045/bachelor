<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guest extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    /**
     * Determine if the guest's sensitive data should be masked for the current viewer.
     */
    public function shouldMask(): bool
    {
        if (app()->runningInConsole()) {
            return false;
        }

        $viewer = auth()->user();

        if (! $viewer) {
            return true;
        }

        return ! (
            $viewer->canPerform('view', 'guest') ||
            $viewer->canPerformOnAnyGroup('manage', 'guest') ||
            $viewer->canPerformOnAnyGroup('manage', 'reservation') ||
            $viewer->canPerformOnAnyGroup('manage', 'reservation_template')
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->shouldMask() ? __('Guest') : $value
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->shouldMask() ? '-' : $value
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->shouldMask() ? '-' : $value
        );
    }

    public function reservations(): MorphMany
    {
        return $this->morphMany(Reservation::class, 'reserver');
    }
}
