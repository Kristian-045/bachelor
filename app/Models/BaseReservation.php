<?php

namespace App\Models;

use App\Data\ReservationType;
use App\Services\GroupService;
use App\Services\GuestService;
use App\Services\UserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

abstract class BaseReservation extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => ReservationType::class,
        ];
    }

    /*
     |--------------------------------------------------------------------------
     | Accessors (shared)
     |--------------------------------------------------------------------------
     */

    // Get the expansion model for this reservation/template based on type
    protected function expansion(): Attribute
    {
        return Attribute::make(
            get: function () {
                $relation = $this->type->relation();

                if (!$relation) {
                    return null;
                }

                // Load the relation if not already loaded
                if (!$this->relationLoaded($relation)) {
                    $this->load($relation);
                }

                return $this->$relation;
            }
        );
    }

    protected function reserverTypeName(): Attribute
    {
        return Attribute::make(
            get: fn() => class_basename($this->reserver_type)
        );
    }

    public function reserverName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->reserver?->name
        );
    }

    protected function reserverLink(): Attribute
    {
        return Attribute::make(
            get: function () {
                $model = $this->reserver;

                if (!$model) {
                    return '#';
                }

                if (method_exists($model, 'trashed') && $model->trashed()) {
                    return '';
                }

                return match (get_class($model)) {
                    Group::class => route('group.view', $model),
                    User::class => route('user.view', $model),
                    Guest::class => route('guest.view', $model),
                    default => '#',
                };
            }
        );
    }

    /*
     |--------------------------------------------------------------------------
     | Relationships (shared)
     |--------------------------------------------------------------------------
     */

    public static function eagerLoadReservers(iterable $models): void
    {
        $groups = [];
        $users = [];
        $guests = [];

        foreach ($models as $model) {
            if ($model->reserver_type === Group::class) {
                $groups[] = $model->reserver_id;
            } elseif ($model->reserver_type === User::class) {
                $users[] = $model->reserver_id;
            } elseif ($model->reserver_type === Guest::class) {
                $guests[] = $model->reserver_id;
            }
        }

        $groupModels = app(GroupService::class)->getGroupsByIds($groups);
        $userModels = app(UserService::class)->getUsersByIds($users);
        $guestModels = app(GuestService::class)->getGuestsByIds($guests);

        foreach ($models as $model) {
            $relation = null;
            if ($model->reserver_type === Group::class) {
                $relation = $groupModels->find($model->reserver_id);
            } elseif ($model->reserver_type === User::class) {
                $relation = $userModels->find($model->reserver_id);
            } elseif ($model->reserver_type === Guest::class) {
                $relation = $guestModels->find($model->reserver_id);
            }
            $model->setRelation('reserver', $relation);
        }
    }

    public function reserver(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    public function sportField(): BelongsTo
    {
        return $this->belongsTo(SportField::class);
    }

    /*
     |--------------------------------------------------------------------------
     | Extensions
     |--------------------------------------------------------------------------
     */

    public function extension(): Model|null
    {
        return $this->expansion;
    }

    public function capacity(): HasOne
    {
        return $this->hasOne(CapacityReservation::class);
    }

    public function unavailability(): HasOne
    {
        return $this->hasOne(Unavailability::class);
    }

}
