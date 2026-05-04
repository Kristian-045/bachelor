<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use App\Models\Reservation;
use App\Data\ReservationType;
use App\Services\GroupService;
use Illuminate\Http\Response;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;
use Carbon\Carbon;

class CalendarFeedController extends Controller
{
    public function show(string $token): Response
    {
        $user = User::where('calendar_token', $token)->firstOrFail();

        $groupIds = app(GroupService::class)->getGroupsForUser($user)->pluck('id');

        $threeMonthsAgo = Carbon::now()->subMonths(3)->startOfDay();

        $reservations = Reservation::query()
            ->where('start_time', '>=', $threeMonthsAgo)
            ->whereIn('type', [ReservationType::Normal, ReservationType::Capacity])
            ->where(function ($query) use ($user, $groupIds) {
                $query->where(function ($q) use ($user) {
                    $q->where('reserver_type', User::class)
                        ->where('reserver_id', $user->id);
                })
                ->when($groupIds->isNotEmpty(), function ($q) use ($groupIds) {
                    $q->orWhere(function ($sq) use ($groupIds) {
                        $sq->where('reserver_type', Group::class)
                            ->whereIn('reserver_id', $groupIds);
                    });
                })
                ->orWhereHas('attendees', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            })
            ->with(['sportField', 'capacity'])
            ->get();

        Reservation::eagerLoadReservers($reservations);

        $calendar = Calendar::create(__('Reservations for :name', ['name' => $user->getRawOriginal('name')]));

        foreach ($reservations as $reservation) {
            $title = __('Reservation: :field', ['field' => $reservation->sportField->name]);
            
            if ($reservation->type === ReservationType::Capacity && $reservation->capacity?->title) {
                $title = $reservation->capacity->title . ' - ' . $reservation->sportField->name;
            }

            $event = Event::create($title)
                ->startsAt($reservation->start_time)
                ->endsAt($reservation->end_time)
                ->description($this->generateDescription($reservation));
            
            $calendar->event($event);
        }

        return response($calendar->get())
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="reservations.ics"');
    }

    private function generateDescription(Reservation $reservation): string
    {
        $description = __('Sport Field: :name', ['name' => $reservation->sportField->name]) . "\n";
        
        if ($reservation->reserver_type === Group::class) {
            $description .= __('Reserver: :name', ['name' => $reservation->reserver->name]) . "\n";
        }
        
        if ($reservation->total_cost > 0) {
            $description .= __('Price: :price', ['price' => $reservation->total_cost]) . "\n";
        }

        return $description;
    }
}
