<?php

namespace App\Repositories;

use App\Models\Doctor;
use App\Repositories\Contracts\DoctorRepositoryInterface;
use Carbon\Carbon;

class DoctorRepository implements DoctorRepositoryInterface
{
    public function findWithDetails(string $id, ?string $slotDate = null): ?Doctor
    {
        return Doctor::query()
            ->with([
                'user',
                'specialist',

                'ratings' => function ($query): void {
                    $query->with('patient')->latest()->limit(5);
                },

                'availabilities' => function ($query) use ($slotDate): void {
                    $query->where('is_booked', false);

                    if ($slotDate) {
                        $query->whereDate('date', $slotDate);
                    } else {
                        $query->whereDate('date', '>=', Carbon::today());
                    }

                    $query
                        ->orderBy('date')
                        ->orderBy('start_time');
                },
            ])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->find($id);
    }

    /**
     * Check if a doctor is favorited by a user.
     */
    public function isFavorite(Doctor $doctor, string $userId): bool
    {
        return $doctor->favorites()
            ->where('patient_id', $userId)
            ->exists();
    }

    /**
     * Get unique patients count for a doctor.
     */
    public function getUniquePatientsCount(Doctor $doctor): int
    {
        return (int) $doctor->bookings()
            ->distinct('patient_id')
            ->count('patient_id');
    }
}
