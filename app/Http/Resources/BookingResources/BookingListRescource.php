<?php

namespace App\Http\Resources\BookingResources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingListRescource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "patient_id"=>$this->id,
            "time"=>$this->time,
            "date"=>$this->date,
            "doctor"=>[
                "doctor_id"=>$this->doctor->id,
                "doctor_name"=>$this->doctor?->user?->name,
                "doctor_image"=>$this->doctor?->user?->profile_image,
                "specialist"=>$this->doctor?->specialist?->name,
                "latitude"=>$this->doctor?->latitude,
                "longitude"=>$this->doctor?->longitude,
            ],
            "status"=>$this->status
            
        ];
    }
}
