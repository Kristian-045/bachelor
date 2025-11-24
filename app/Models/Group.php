<?php

namespace App\Models;

use App\Observers\GroupObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([GroupObserver::class])]
class Group extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'is_public' => 'boolean',
        'contact_information' => 'array',
        'deleted_at' => 'datetime',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    public function reservations(): MorphMany
    {
        return $this->morphMany(Reservation::class, 'reserver');
    }

    public function recurringReservations(): MorphMany
    {
        return $this->morphMany(RecurringReservation::class, 'reserver');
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

    #[Scope]
    protected function visibleToUser(Builder $query): void
    {
        $user = auth()->user();
        if (!$user?->can('view_hidden_group_global')) {
            $query->where('is_public', true);
        }
    }
}
