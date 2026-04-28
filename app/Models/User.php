<?php

namespace App\Models;

use App\Models\Concerns\HasPermissions;
use App\Notifications\Auth\ResetPassword;
use App\Notifications\Auth\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, HasPermissions, Notifiable, SoftDeletes;

    /**
     * Whether to temporarily skip privacy masking for this instance.
     * Useful for showing the reserver's name in specific contexts.
     */
    public bool $force_unmask = false;

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmail);
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->getRawOriginal('email');
    }

    public function getEmailForVerification(): string
    {
        return $this->getRawOriginal('email');
    }

    public function routeNotificationForMail($notification = null): string
    {
        return $this->getRawOriginal('email');
    }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'calendar_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'calendar_token',
    ];

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            $user->calendar_token = Str::random(60);
        });
    }

    public function getCalendarFeedUrl(): string
    {
        return route('calendar.feed', ['token' => $this->calendar_token]);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine if the user's sensitive data should be masked for the current viewer.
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

        if ($viewer->is($this)) {
            return false;
        }

        // Managers of users can see real data (global or group)
        // Managers of reservations or templates must have global permission to see unmasked user data
        // Or users with explicit view_user_global permission
        return ! (
            $viewer->canPerform('view', 'user') ||
            $viewer->canPerformOnAnyGroup('manage', 'user') ||
            $viewer->canPerform('manage', 'reservation') ||
            $viewer->canPerform('manage', 'reservation_template')
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->shouldMask() ? __('User') : $value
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

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function reservations(): MorphMany
    {
        return $this->morphMany(Reservation::class, 'reserver');
    }

    public function reservationTemplates(): MorphMany
    {
        return $this->morphMany(ReservationTemplate::class, 'reserver');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class)
            ->withPivot('role_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'group_user')
            ->withPivot('group_id');
    }

    public function createdGroups(): HasMany
    {
        return $this->hasMany(Group::class, 'created_by');
    }

    public function createdReservationTemplates(): HasMany
    {
        return $this->hasMany(ReservationTemplate::class, 'created_by');
    }

    public function capacityReservations(): BelongsToMany
    {
        return $this->belongsToMany(
            CapacityReservation::class,
            'reservation_attendees',
            'user_id',
            'capacity_reservation_id'
        )
            ->using(ReservationAttendee::class)
            ->withPivot('id')
            ->withTimestamps();
    }
}
