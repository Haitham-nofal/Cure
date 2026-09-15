<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RatingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return[
            "id" => $this->id,
            "patient_id" => $this->patient_id,
            "doctor_id" => $this->doctor_id,
            "rating" => $this->rating,
            "comment" => $this->comment,
            "booking_id" => $this->booking_id,
        ];
    }
}
