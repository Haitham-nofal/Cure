<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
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
            'patient_id' => $this->patient_id,
            'doctor' => [
                'id' => $this->doctor?->id,
                'name' => $this->doctor?->user?->name,
                'specialist' => $this->doctor?->specialist?->name,
                'profile_image' => $this->doctor?->user?->profile_image,
            ],
            'slot' => [
                'id' => $this->slot?->id,
                'date' => $this->slot?->date ? Carbon::parse($this->slot->date)->format('Y-m-d') : null,
                'start_time' => $this->slot?->start_time ? Carbon::parse($this->slot->start_time)->format('h:i A') : null,
                'end_time' => $this->slot?->end_time ? Carbon::parse($this->slot->end_time)->format('h:i A') : null,
            ],
            'consultation_type' => $this->consultation_type,
            'date' => $this->date ? Carbon::parse($this->date)->format('Y-m-d') : null,
            'time' => $this->time ? Carbon::parse($this->time)->format('h:i A') : null,
            'status' => $this->status,
            'price' => (float) $this->price,
            'payment_status' => $this->payment_status,
            'payment_url' => $this->whenNotNull($this->payment_url),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
