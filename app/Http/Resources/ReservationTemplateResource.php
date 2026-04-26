<?php

namespace App\Http\Resources;

use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationTemplateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'sport_field_id' => $this->sport_field_id,
            'reserver_type' => $this->reserver_type,
            'reserver_id' => $this->reserver_id,
            'type' => $this->type,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'days_of_week' => $this->days_of_week,
            'from_date' => $this->from_date,
            'until_date' => $this->until_date,
            'generated_until_date' => $this->generated_until_date,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'sport_field' => new SportFieldResource($this->whenLoaded('sportField')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'capacity_reservation' => new CapacityReservationResource($this->whenLoaded('capacity')),
            'unavailability' => new UnavailabilityResource($this->whenLoaded('unavailability')),
            'reserver' => $this->whenLoaded('reserver', function() {
                return match(true) {
                    $this->reserver instanceof User => new UserResource($this->reserver),
                    $this->reserver instanceof Group => new GroupResource($this->reserver),
                    $this->reserver instanceof Guest => new GuestResource($this->reserver),
                    default => $this->reserver,
                };
            }),
        ];
    }
}
