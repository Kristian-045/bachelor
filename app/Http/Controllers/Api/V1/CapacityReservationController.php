<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CapacityReservation;
use App\Models\ReservationAttendee;
use App\Models\User;
use App\Services\CapacityReservationService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;

/**
 * @group Capacity Reservations
 *
 * APIs for attending or canceling attendance in capacity-based reservations.
 */
class CapacityReservationController extends Controller
{
    protected $capacityService;

    public function __construct(CapacityReservationService $capacityService)
    {
        $this->capacityService = $capacityService;
    }

    /**
     * Attend Reservation
     *
     * Register a user to attend a capacity-based reservation.
     *
     * @authenticated
     * @urlParam capacity_reservation int required The ID of the capacity reservation. Example: 1
     * @bodyParam user_id int optional The ID of the user to register. Defaults to the authenticated user.
     * @response {
     *  "message": "Successfully registered for the reservation."
     * }
     */
    public function attend(Request $request, CapacityReservation $capacity_reservation): JsonResponse
    {
        $user = $request->filled('user_id') 
            ? User::findOrFail($request->user_id) 
            : $request->user();

        $result = $this->capacityService->attend($capacity_reservation, $user);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Cancel Attendance
     *
     * Remove a user's registration from a capacity-based reservation.
     *
     * @authenticated
     * @urlParam attendee int required The ID of the ReservationAttendee (pivot record). Example: 1
     * @response {
     *  "message": "Attendance cancelled successfully."
     * }
     */
    public function cancelAttendance(ReservationAttendee $attendee): JsonResponse
    {
        $result = $this->capacityService->cancelAttendance($attendee);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
