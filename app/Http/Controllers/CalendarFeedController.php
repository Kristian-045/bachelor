<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use App\Models\Reservation;
use App\Data\ReservationType;
use App\Services\GroupService;
use App\Queries\ReservationQuery;
use Illuminate\Http\Response;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;
use Carbon\Carbon;

class CalendarFeedController extends Controller
{
    public function show(string $token): Response
    {
        $user = User::where('calendar_token', $token)->firstOrFail();

        $groups = app(GroupService::class)->getGroupsForUser($user);
        
        $reservers = [User::class . ':' . $user->id];
        foreach ($groups as $group) {
            $reservers[] = get_class($group) . ':' . $group->id;
        }

        $threeMonthsAgo = Carbon::now()->subMonths(3)->startOfDay();

        $reservations = (new ReservationQuery)->query([
            'filter' => [
                'reservers' => $reservers,
                'start_time' => '>=' . $threeMonthsAgo->toDateTimeString(),
                'type' => implode(',', [ReservationType::Normal->name, ReservationType::Capacity->name]),
            ],
        ])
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
