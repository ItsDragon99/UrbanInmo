<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'real_estate_id' => $this->real_estate_id,
            'rent_start' => $this->rent_start?->toDateString(),
            'rent_end' => $this->rent_end?->toDateString(),
            'reason_end' => $this->reason_end,
            'tenant' => new OwnerResource($this->whenLoaded('user')),
            'real_estate' => $this->whenLoaded('realEstate', fn () => [
                'id' => $this->realEstate->id,
                'title' => $this->realEstate->title,
            ]),
            'review' => new CommentResource($this->whenLoaded('comment')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
