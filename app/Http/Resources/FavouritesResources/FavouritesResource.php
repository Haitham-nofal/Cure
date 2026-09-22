<?php

namespace App\Http\Resources\FavouritesResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavouritesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'doctor' => [
                'id' => $this->doctor?->id,
                'name' => $this->doctor?->user?->name,
                'specialist' => $this->doctor?->specialist?->name,
                'image' => $this->doctor?->user?->profile_image,
                'latitude' => $this->doctor?->latitude,
                'longitude' => $this->doctor?->longitude,
                'opening_hours' => $this->doctor?->opening_hours,
                'rating_avg' => $this->doctor?->rating_avg,
                'ratings_count' => $this->doctor?->ratings_count,
            ],

        ];
    }
}
