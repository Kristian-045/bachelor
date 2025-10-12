<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use phpDocumentor\Reflection\Types\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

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


    public function can($abilities, $arguments = []): bool
    {
        $global_permissions = \Auth::user()?->getGlobalPermissions();
        if (is_string($abilities) && $global_permissions->contains($abilities)) {
            return true;
        }

        return parent::can($abilities, $arguments);
    }

    public function getGlobalPermissions(): \Illuminate\Support\Collection
    {
        return Permission::whereHas('roles.users', function ($query) {
            $query->where('users.id', $this->id);
        })->get()->pluck('code');
    }


    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function reservations(): MorphMany
    {
        return $this->morphMany(Reservation::class, 'reserver');
    }

    public function recurringReservations(): MorphMany
    {
        return $this->morphMany(RecurringReservation::class, 'reserver');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'group_user');
    }

    public function createdGroups(): HasMany
    {
        return $this->hasMany(Group::class, 'created_by');
    }

    public function createdRecurringReservations(): HasMany
    {
        return $this->hasMany(RecurringReservation::class, 'created_by');
    }
}
