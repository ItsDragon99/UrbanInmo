<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $private = $request->user()?->can('view', $this->resource) ?? false;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'photo_url' => $this->avatar_url,
            'role' => $this->role->value,
            'email' => $this->when($private, $this->email),
            'phone' => $this->when($private, $this->phone),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
