<?php

namespace App\Http\Resources\BookingResources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingRateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id"=>$this->id,
            "booking" => [
                'id' => $this->booking_id,
                'doctor_id' => $this->doctor_id,
                "patient_id" => $this->patient_id
            ],
            "rating" =>
            [
                'comment' => $this->comment,
                "rating" => $this->rating
            ]
        ];
    }
}
