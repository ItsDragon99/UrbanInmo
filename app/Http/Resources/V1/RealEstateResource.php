<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RealEstateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'size' => $this->size,
            'rooms' => $this->rooms,
            'bathrooms' => $this->bathrooms,
            'price' => (float) $this->price,
            'has_garage' => $this->has_garage,
            'has_garden' => $this->has_garden,
            'has_patio' => $this->has_patio,
            'is_occupied' => $this->is_occupied,
            'address' => new AddressResource($this->whenLoaded('address')),
            'photos' => PhotoResource::collection($this->whenLoaded('photos')),
            'owner' => new OwnerResource($this->whenLoaded('user')),
            'pdf_url' => route('rental.pdf', $this->resource),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
