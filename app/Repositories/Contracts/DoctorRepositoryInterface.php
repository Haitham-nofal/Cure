<?php

namespace App\Repositories\Contracts;

use App\Models\Doctor;

interface DoctorRepositoryInterface
{
    /**
     * Find doctor by ID with relations and aggregates for the profile view.
     */
    public function findWithDetails(string $id, ?string $slotDate = null): ?Doctor;

    /**
     * Check if a doctor is favorited by a user.
     */
    public function isFavorite(Doctor $doctor, string $userId): bool;

    /**
     * Get unique patients count for a doctor.
     */
    public function getUniquePatientsCount(Doctor $doctor): int;
}
