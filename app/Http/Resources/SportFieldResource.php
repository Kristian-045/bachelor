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
            'image_url' => $this->image_url,
            'opening_hours' => $this->opening_hours,
            'contact_information' => $this->contact_information,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
