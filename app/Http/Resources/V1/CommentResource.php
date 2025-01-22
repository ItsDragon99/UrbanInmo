<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'rental_id' => $this->rental_id,
            'comment' => $this->comment,
            'rating' => $this->rating,
            'author' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'photo_url' => $this->user->avatar_url,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
