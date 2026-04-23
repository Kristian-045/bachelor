<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReservationTemplate extends BaseReservation
{
    use HasFactory;

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'days_of_week' => 'array',
            'from_date' => 'date',
            'until_date' => 'date',
            'generated_until_date' => 'date',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
        ]);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'template_id');
    }

    protected function untilDateFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->until_date?->format('d.m.Y') ?? '-'
        );
    }

    protected function fromDateFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->from_date?->format('d.m.Y') ?? '-'
        );
    }

    protected function generatedUntilDateFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->generated_until_date?->format('d.m.Y') ?? '-'
        );
    }

    protected function daysOfWeekFormatted(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (empty($this->days_of_week)) {
                    return '-';
                }

                return collect($this->days_of_week)
                    ->map(fn ($day) => (int) $day)
                    ->sort()
                    ->map(fn ($day) => __(Carbon::now()->dayOfWeek($day)->shortDayName))
                    ->values()
                    ->implode(', ');
            }
        );
    }
}
