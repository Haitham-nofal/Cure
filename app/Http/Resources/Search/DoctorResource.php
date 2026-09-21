<?php

namespace App\Http\Resources\Search;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'image' => $this->user?->image,

            'name' => $this->user?->name,

            'specialist' => $this->specialist?->name,

             

            'rating' => [
                'average' => $this->rating_avg,
                'count' => $this->ratings_count,
            ],

            'working_hours' => $this->opening_hours,

            'consultation_price' => $this->consultation_price,
        ];
    }
}