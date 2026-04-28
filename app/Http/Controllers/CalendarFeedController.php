<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;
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
            ],
        ])
        ->with(['sportField'])
        ->get();

        Reservation::eagerLoadReservers($reservations);

        $calendar = Calendar::create(__('Reservations for :name', ['name' => $user->getRawOriginal('name')]));

        foreach ($reservations as $reservation) {
            $event = Event::create(__('Reservation: :field', ['field' => $reservation->sportField->name]))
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
        $description .= __('Reserver: :name', ['name' => $reservation->reserver->name]) . "\n";
        $description .= __('Type: :type', ['type' => $reservation->type->name]) . "\n";
        
        if ($reservation->total_cost > 0) {
            $description .= __('Price: :price', ['price' => $reservation->total_cost]) . "\n";
        }

        return $description;
    }
}
