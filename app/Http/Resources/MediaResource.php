<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'year' => $this->year,
            'score' => (float) $this->score,
            'aura' => $this->aura,
            'auraLabel' => match ($this->aura) {
                'high-energy' => 'High Energy',
                'melancholy' => 'Melancholy',
                default => 'Binge Mode',
            },
            'description' => $this->description,
            'image' => $this->image,
            'genres' => $this->genres ?? [],
            'author' => $this->author,
            'users' => UserResource::collection($this->whenLoaded('users')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
