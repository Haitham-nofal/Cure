<?php

namespace App\Http\Resources\BookingResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingCancelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'doctor'=>[
                'id'=>$this->doctor_id,
                'name'=>$this->doctor?->user?->name,
                'specialist'=>$this->doctor?->specialist?->name

            ],
            'booking'=>[
                'id'=>$this->id,
                'canceled_by' =>$this->cancelled_by,
                'time'=>$this->time,
                "name"=>$this->patient?->name,
                'canceled_reason'=>$this->cancel_reason ?? null,
                'status'=>$this->status,
                'date'=>$this->date
            ]
        ];
    }
}
