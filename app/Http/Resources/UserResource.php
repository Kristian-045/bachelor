<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'email_verified_at' => $this->email_verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'calendar_feed_url' => $this->when(
                auth()->id() === $this->id,
                fn () => $this->getCalendarFeedUrl()
            ),
            'groups' => GroupResource::collection($this->whenLoaded('groups')),
            'roles' => RoleResource::collection($this->whenLoaded('roles')),
        ];
    }
}
