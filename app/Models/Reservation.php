<?php

namespace App\Models;

use App\Data\ReservationStatus;
use App\Data\ReservationType;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Reservation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'type' => ReservationType::class,
        'status' => ReservationStatus::class,
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'token' => 'hashed'
    ];

    protected $hidden = [
        'token',
    ];

    protected function date(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->start_time?->format('d.m.Y')
        );
    }

    protected function startTimeOnly(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->start_time?->format('H:i')
        );
    }

    protected function endTimeOnly(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->end_time?->format('H:i')
        );
    }

    protected function reserverTypeName(): Attribute
    {
        return Attribute::make(
            get: fn() => class_basename($this->reserver_type)
        );
    }

    protected function timeSlotMinutes(): Attribute
    {
        return Attribute::make(
            get: fn() => (
                $this->start_time->hour * 60
                + $this->start_time->minute
                - config('reservation.start_time_hour') * 60
            )
        );
    }

    protected function durationMinutes(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->start_time->diffInMinutes($this->end_time)
        );
    }

    protected function reserverLink(): Attribute
    {
        return Attribute::make(
            get: function () {
                $model = $this->reserver;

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

    public function reserverName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->reserver?->name,
        );
    }

    public function reserver(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    public function sportField(): BelongsTo
    {
        return $this->belongsTo(SportField::class);
    }

    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('start_time', '>', now());
    }

    /* =======================
     | Extensions
     ======================= */

    public function capacity(): HasOne
    {
        return $this->hasOne(CapacityReservation::class);
    }

    public function unavailability(): HasOne
    {
        return $this->hasOne(Unavailability::class);
    }
}
