<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sport_field_id' => $this->sport_field_id,
            'reserver_type' => $this->reserver_type,
            'reserver_id' => $this->reserver_id,
            'type' => $this->type,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'total_cost' => $this->total_cost,
            'verified_at' => $this->verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'sport_field' => new SportFieldResource($this->whenLoaded('sportField')),
            'attendees' => ReservationAttendeeResource::collection($this->whenLoaded('attendees')),
            'capacity_reservation' => new CapacityReservationResource($this->whenLoaded('capacity')),
            'unavailability' => new UnavailabilityResource($this->whenLoaded('unavailability')),
        ];
    }
}
