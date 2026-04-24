<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'is_public' => 'boolean',
        'contact_information' => 'array',
        'deleted_at' => 'datetime',
    ];

    protected function contactInformation(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true) ?: [],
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

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role_id')
            ->withTimestamps();
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function groupUsers()
    {
        return $this->hasMany(GroupUser::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    #[Scope]
    protected function visibleToUser(Builder $query): void
    {
        $user = auth()->user();

        if ($user?->can('view_hidden_group_global')) {
            return;
        }

        $query->where(function ($q) use ($user) {
            $q->where('is_public', true);

            if ($user) {
                $q->orWhereHas('users', fn ($qu) => $qu->where('users.id', $user->id));
            }
        });
    }
}
