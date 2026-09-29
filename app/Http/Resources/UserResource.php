<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'birth_date'    => $this->birth_date?->format('Y-m-d'),
            'gender'        => $this->gender,
            'country'       => $this->country,
            'language'      => $this->language,

            // تحويل مسار الصورة إلى رابط كامل يعمل مباشرة على الـ Client
            'profile_image' => $this->profile_image ? asset($this->profile_image) : null,

            'role'          => $this->role,
            'created_at'    => $this->created_at?->toIso8601String(),
            'updated_at'    => $this->updated_at?->toIso8601String(),
        ];
    }
}
