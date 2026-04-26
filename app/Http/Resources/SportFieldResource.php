<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SportFieldResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'capacity' => $this->capacity,
            'hourly_rate' => $this->hourly_rate,
            'min_booking_duration' => $this->min_booking_duration,
            'max_booking_duration' => $this->max_booking_duration,
            'image_url' => $this->image_url,
            'opening_hours' => $this->opening_hours,
            'contact_information' => $this->contact_information,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
