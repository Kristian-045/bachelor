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

    public function canPerform(string $action, string $model_name, Group $group = null): bool{
        return $this->can("{$action}_{$model_name}_global") ||
            $this->can("{$action}_{$model_name}_group", $group);
    }

    public function can($abilities, $arguments = []): bool
    {
        if (! is_string($abilities)) {
            return false;
        }

        $global_permissions = $this->getGlobalPermissions();
        if ($global_permissions->contains($abilities)) {
            return true;
        }

        if (! empty($arguments) && $arguments[0] instanceof Group) {
            $group_permissions = $this->getGroupPermission($arguments[0]);
            if ($group_permissions->contains($abilities)) {
                return true;
            }
        }

        return false;
    }

    public function getGlobalPermissions(): \Illuminate\Support\Collection
    {
        return Permission::scope('global')
            ->whereHas('roles.users', function ($query) {
                $query->where('users.id', $this->id);
            })->get()->pluck('code');
    }

    public function getGroupPermission(Group $group)
    {
        return $this->roles()->wherePivot('group_id', $group->id)->first()
            ?->permissions()->scope('group')
            ->get()->pluck('code');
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

    public function recurringReservations(): MorphMany
    {
        return $this->morphMany(RecurringReservation::class, 'reserver');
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

    public function createdRecurringReservations(): HasMany
    {
        return $this->hasMany(RecurringReservation::class, 'created_by');
    }
}
