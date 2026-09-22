<?php

namespace App\Http\Resources\BookingResources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingAgainResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
    'patient' => [
        'id' => $this->patient_id,
        'name' => $this->patient?->user?->name,
        'consultation_type' => $this->consultation_type,
    ],

    'doctor' => [
        'id' => $this->doctor_id,
        'name' => $this->doctor?->user?->name,
        'specialist' => $this->doctor?->specialist?->name,
    ],

    'booking' => [
        'date' => $this->date,
        'time' => $this->time,
        'status' => $this->status,
        'price' => $this->price,
        'payment_status' => $this->payment_status,
    ],
];
    }
}
