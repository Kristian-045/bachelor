<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Reservation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'token' => 'hashed'
    ];

    protected $hidden = [
        'token',
    ];

    public function getReserverTypeNameAttribute(): string
    {
        return class_basename($this->reserver_type);
    }

    // Minutes from the start of the day
    public function getTimeSlotMinutesAttribute(): int
    {
        $calendarStartHour = config('reservation.start_time_hour');
        return $this->start_time->hour * 60 + $this->start_time->minute - $calendarStartHour * 60;
    }

    public function getDurationMinutesAttribute(): int
    {
        return $this->start_time->diffInMinutes($this->end_time);
    }

    public function getReserverLinkAttribute(): string
    {
        $model = $this->reserver;

        if (method_exists($model, 'trashed') && $model->trashed()) return '';

        return match (get_class($model)) {
            Group::class => route('group.view', $model),
            User::class => route('user.view', $model),
            Guest::class => route('guest.view', $model),
            default => '#',
        };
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
}
