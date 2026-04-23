<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Models\SportField;
use App\Queries\ReservationQuery;
use App\Services\CalendarService;
use App\Services\ReservationService;
use App\Services\ReserverSearchService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Reservations
 * 
 * APIs for managing reservations.
 */
class ReservationController extends Controller
{
    protected $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * List Reservations
     *
     * Get a list of reservations with optional filtering and sorting.
     *
     * @queryParam filter[sport_field_id] int Filter by sport field ID.
     * @queryParam filter[upcoming] bool Filter only upcoming reservations.
     * @queryParam filter[reserver_type] string Filter by reserver type.
     * @queryParam filter[reserver_id] int Filter by reserver ID.
     * @queryParam sort string Sort by start_time, created_at, etc. Example: -start_time
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $queryInstance = new ReservationQuery();
        $query = $queryInstance->query($request->all());
        $query = $queryInstance->applyPermissionScope($query, 'reservation');

        $reservations = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return ReservationResource::collection($reservations);
    }

    /**
     * List My Reservations
     *
     * Get a list of the authenticated user's reservations.
     *
     * @authenticated
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     */
    public function myReservations(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $params = $request->all();
        // Force filter to only show this user's reservations
        $params['filter']['reservers'] = "User:{$user->id}";

        $queryInstance = new ReservationQuery();
        $query = $queryInstance->query($params);
        $query = $queryInstance->applyPermissionScope($query, 'reservation');

        $reservations = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return ReservationResource::collection($reservations);
    }    /**
     * View Reservation
     *
     * Get details of a specific reservation.
     */
    public function show(Reservation $reservation): ReservationResource
    {
        $this->authorize('view', $reservation);

        return new ReservationResource($reservation->load(['sportField', 'attendees.user']));
    }

    /**
     * Create Reservation
     *
     * Create a new reservation. Can be as an authenticated user or a guest.
     *
     * @bodyParam sport_field_id int required The sport field ID.
     * @bodyParam date string required The date (Y-m-d).
     * @bodyParam start_time string required The start time (H:i).
     * @bodyParam end_time string required The end time (H:i).
     * @bodyParam type string required One of: Normal, Capacity, Unavailability.
     * @bodyParam reserver_type string required App\Models\User or App\Models\Group or App\Models\Guest.
     * @bodyParam reserver_id int required The ID of the reserver.
     * @bodyParam guest_data object optional Required if reserver_type is Guest.
     */
    public function store(Request $request): ReservationResource|JsonResponse
    {
        if ($request->input('reserver_type') === 'App\Models\Guest') {
            $result = $this->reservationService->storeAsGuest($request->all(), $request->input('guest_data', []));
        } else {
            $result = $this->reservationService->store($request->all());
        }

        if ($result->isError()) {
            return response()->json(['message' => $result->message, 'errors' => $result->data], 422);
        }

        return (new ReservationResource($result->data))
            ->additional(['message' => $result->message]);
    }

    /**
     * Update Reservation
     *
     * Update an existing reservation.
     *
     * @authenticated
     */
    public function update(Request $request, Reservation $reservation): ReservationResource|JsonResponse
    {
        $result = $this->reservationService->update($reservation, $request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message, 'errors' => $result->data], 422);
        }

        return new ReservationResource($result->data);
    }

    /**
     * Delete Reservation
     *
     * Delete a reservation.
     *
     * @authenticated
     */
    public function destroy(Reservation $reservation): JsonResponse
    {
        $result = $this->reservationService->destroy($reservation);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Calendar Data
     *
     * Get calendar data for a sport field and date range.
     *
     * @queryParam sport_field_id int required.
     * @queryParam start string required date (Y-m-d).
     * @queryParam end string required date (Y-m-d).
     */
    public function calendar(Request $request, CalendarService $calendarService): JsonResponse
    {
        $request->validate([
            'sport_field_id' => 'required|exists:sport_fields,id',
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $sportField = SportField::find($request->sport_field_id);
        $data = $calendarService->getCalendarData(
            $sportField,
            $request->start,
            $request->end
        );

        return response()->json($data);
    }

    /**
     * Search Reservers
     *
     * Search for users or groups that can be used as reservers.
     *
     * @authenticated
     *
     * @queryParam search string required.
     */
    public function searchReservers(Request $request, ReserverSearchService $searchService): JsonResponse
    {
        $request->validate(['search' => 'required|string|min:2']);
        $results = $searchService->search($request->search);

        return response()->json($results);
    }

    /**
     * Verify Guest Reservation
     *
     * Verify a guest reservation via email hash.
     *
     * @urlParam reservation int required.
     */
    public function verifyGuest(Reservation $reservation): JsonResponse
    {
        $result = $this->reservationService->verifyGuest($reservation);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json([
            'message' => $result->message,
            'token' => $result->data,
        ]);
    }
}
