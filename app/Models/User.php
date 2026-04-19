<?php

namespace App\Models;

use App\Notifications\Auth\ResetPassword;
use App\Notifications\Auth\VerifyEmail;
use App\Models\Concerns\HasPermissions;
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
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasPermissions, SoftDeletes;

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

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if ($this->trashed()) {
                    $deleted_prefix_end_index = strpos($value, ' ');
                    return substr($value, $deleted_prefix_end_index + 1);
                }
                return $value;
            }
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
            ->withTimestamps();
    }
}
