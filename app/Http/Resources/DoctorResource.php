<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
      return [
        "id" => $this->id,
        "name" => $this->user->name ?? $this->name,
        "specialist_id" => $this->specialist_id,
        "about" => $this->about,
        "experience" => $this->experience,
        "consultation_price" => $this->consultation_price,
        "latitude" => $this->latitude,
        "longitude" => $this->longitude,
        "opening_hours" => $this->opening_hours,
        "rating_avg" => $this->rating_avg,
        "rating_count" => $this->ratings_count,
        "distance" => isset($this->distance) ? round($this->distance, 1) . ' km' : null,
        "specialist" => new SpecialistsResource($this->specialist),
    ];
    }
}
