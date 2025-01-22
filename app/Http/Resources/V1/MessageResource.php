<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
            'real_estate' => $this->whenLoaded('realEstate', fn () => $this->realEstate ? [
                'id' => $this->realEstate->id,
                'title' => $this->realEstate->title,
            ] : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
