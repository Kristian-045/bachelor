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

    /**
     * Whether to temporarily skip privacy masking for this instance.
     */
    public bool $force_unmask = false;

    protected $guarded = ['id'];

    public function routeNotificationForMail($notification = null): string
    {
        return $this->getRawOriginal('email');
    }

    /**
     * Determine if the guest's sensitive data should be masked for the current viewer.
     */
    public function shouldMask(): bool
    {
        if ($this->force_unmask) {
            return false;
        }

        if (app()->runningInConsole()) {
            return false;
        }

        $viewer = auth()->user();

        if (! $viewer) {
            return true;
        }

        // Managers of guests can see real data
        // Managers of reservations or templates must have global permission to see unmasked guest data
        // Or users with explicit view_guest_global permission
        return ! (
            $viewer->canPerform('view', 'guest') ||
            $viewer->canPerformOnAnyGroup('manage', 'guest') ||
            $viewer->canPerform('manage', 'reservation') ||
            $viewer->canPerform('manage', 'reservation_template')
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->shouldMask() ? __('Guest') : $value
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->shouldMask() ? '-' : $value
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->shouldMask() ? '-' : $value
        );
    }

    public function reservations(): MorphMany
    {
        return $this->morphMany(Reservation::class, 'reserver');
    }

    public function reservationTemplates(): MorphMany
    {
        return $this->morphMany(ReservationTemplate::class, 'reserver');
    }
}
