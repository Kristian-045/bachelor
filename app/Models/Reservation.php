<?php

namespace App\Models;

use App\Data\ReservationStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Reservation extends BaseReservation
{
    use HasFactory;

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'verified_at' => 'datetime',
            'status' => ReservationStatus::class,
            'token' => 'hashed',
            'total_cost' => 'decimal:2',
        ]);
    }

    protected $hidden = [
        'token',
    ];

    public function attendees(): HasManyThrough
    {
        return $this->hasManyThrough(
            ReservationAttendee::class,
            CapacityReservation::class,
            'reservation_id',             // FK on capacity_reservations
            'capacity_reservation_id',  // FK on reservation_attendees
            'id',                         // local key on reservations
            'id'                    // local key on capacity_reservations
        );
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(ReservationTemplate::class, 'template_id');
    }

    protected function sportFieldName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->sportField?->name
        );
    }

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

    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('start_time', '>', now());
    }

    public static function calculateCost(int $sportFieldId, Carbon $start, Carbon $end): float
    {
        $sportField = SportField::find($sportFieldId);
        if (!$sportField || !$sportField->hourly_rate) {
            return 0;
        }

        $durationInMinutes = $start->diffInMinutes($end);
        return round(($durationInMinutes / 60) * $sportField->hourly_rate, 2);
    }
}
