<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CapacityReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reservation_id' => $this->reservation_id,
            'reservation_template_id' => $this->reservation_template_id,
            'title' => $this->title,
            'max_people' => $this->max_people,
            'cost' => $this->cost,
            'attendees' => ReservationAttendeeResource::collection($this->whenLoaded('attendees', function () {
                return $this->attendees->map(function ($user) {
                    return $user->pivot->setRelation('user', $user);
                });
            })),
        ];
    }
}
