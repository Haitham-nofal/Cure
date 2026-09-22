<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\User;
use App\Repositories\Contracts\DoctorRepositoryInterface;

class DoctorProfileService
{
    public function __construct(
        protected DoctorRepositoryInterface $doctorRepository
    ) {}

    /**
     * Retrieve a doctor's detailed profile with eager loaded relationships.
     */
    public function getDoctorProfile(
        Doctor|string $doctor,
        ?string $slotDate = null
    ): ?Doctor {
        $id = $doctor instanceof Doctor ? $doctor->id : $doctor;

        return $this->doctorRepository->findWithDetails($id, $slotDate);
    }

    public function isFavorite(Doctor $doctor, ?User $user): bool
    {
        return $user ? $this->doctorRepository->isFavorite($doctor, $user->id) : false;
    }

    public function getPatientsCount(Doctor $doctor): int
    {
        return $this->doctorRepository->getUniquePatientsCount($doctor);
    }

    public function getDoctorDistance(Doctor $doctor, ?float $userLat, ?float $userLng): ?array
    {
        if ($userLat === null || $userLng === null || $doctor->latitude === null || $doctor->longitude === null) {
            return null;
        }

        $km = $this->calculateHaversineDistance(
            $userLat,
            $userLng,
            (float) $doctor->latitude,
            (float) $doctor->longitude
        );

        return [
            'km' => round($km, 2),
            'formatted' => round($km, 1).' km',
        ];
    }

    /**
     * Calculate great-circle distance between two points in kilometers using the Haversine formula.
     */
    public function calculateHaversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }
}
