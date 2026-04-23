<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'group_id' => $this->group_id,
            'default' => $this->default,
            'permissions' => PermissionResource::collection($this->whenLoaded('permissions')),
        ];
    }
}
