<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorProfileResource extends JsonResource
{
    protected array $extraData;

    public function __construct($resource, array $extraData = [])
    {
        parent::__construct($resource);
        $this->extraData = $extraData;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $languages = is_array($this->languages)
            ? $this->languages
            : array_values(array_filter(array_map('trim', explode(',', (string) $this->languages))));

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->user?->name,
            'email' => $this->user?->email,
            'phone' => $this->user?->phone,
            'profile_image' => $this->user?->profile_image,
            'gender' => $this->user?->gender,
            'specialist' => [
                'id' => $this->specialist?->id,
                'name' => $this->specialist?->name,
            ],
            'about' => $this->about,
            'experience' => $this->experience,
            'education' => $this->education,
            'certificates' => $this->certificates,
            'languages' => $languages,
            'consultation_price' => (float) $this->consultation_price,
            'rating_avg' => isset($this->rating) && $this->rating > 0 ? (float) $this->rating : (float) $this->rating_avg,
            'ratings_count' => (int) ($this->extraData['ratings_count'] ?? $this->ratings_count ?? $this->reviews_count),
            'reviews_count' => (int) ($this->extraData['reviews_count'] ?? $this->reviews_count ?? $this->ratings_count),
            'patients_count' => (int) ($this->extraData['patients_count'] ?? $this->patients_count ?? 0),
            'opening_hours' => $this->opening_hours,
            'location' => [
                'latitude' => (float) $this->latitude,
                'longitude' => (float) $this->longitude,
            ],
            'distance' => $this->extraData['distance'] ?? $this->distance,
            'is_favorite' => (bool) ($this->extraData['is_favorite'] ?? $this->is_favorite ?? false),
            'available_slots' => AvailabilityResource::collection($this->whenLoaded('availabilities')),
            'reviews' => RatingResource::collection($this->whenLoaded('ratings')),
        ];
    }
}
