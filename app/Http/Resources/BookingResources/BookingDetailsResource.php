<?php

namespace App\Http\Resources\BookingResources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "time" => $this->time,
            "date" => $this->date,
            "doctor" => [
                "id" => $this->doctor?->id,
                'name' => $this->doctor?->user?->name,
                "specialist" => $this->doctor?->specialist?->name,
                "image" => $this->doctor?->user?->profile_image,
                "lat" => $this->doctor?->latitude,
                "long" => $this->doctor?->longitude,

            ],
            "availabilities" => $this->doctor?->availabilities?->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'is_booked' => $slot->is_booked,
                ];
            })->values()
        ];
    }
}
