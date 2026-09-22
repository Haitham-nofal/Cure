<?php

namespace App\Services;

use App\Models\Availability;
use App\Models\DoctorSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class GenerateAvailabilitiesFromSchedule
{
    public function handle(DoctorSchedule $schedule): int
    {
        if ($schedule->start_date->isBefore(today())) {
    throw new InvalidArgumentException(
        'Start date cannot be in the past.'
    );
}

if (
    $schedule->repeat_type !== 'once' &&
    $schedule->repeat_until->isBefore($schedule->start_date)
) {
    throw new InvalidArgumentException(
        'End date must be greater than or equal to start date.'
    );
}

        $startDate = Carbon::createFromFormat(
            'Y-m-d',
            $schedule->start_date->format('Y-m-d')
        )->startOfDay();

        $endDate = $schedule->repeat_type === 'once'
            ? $startDate->copy()
            : Carbon::createFromFormat(
                'Y-m-d',
                $schedule->repeat_until->format('Y-m-d')
            )->startOfDay();

        if ($endDate->lt($startDate)) {
            throw new InvalidArgumentException(
                'Repeat until date must be greater than or equal to start date.'
            );
        }

        $dates = $this->generateDates(
            $startDate,
            $endDate,
            $schedule->repeat_type
        );

        $createdCount = 0;

        DB::transaction(function () use (
            $schedule,
            $dates,
            &$createdCount
        ) {
            foreach ($dates as $date) {
                $availability = Availability::firstOrCreate(
                    [
                        'schedule_id' => $schedule->id,
                        'doctor_id' => $schedule->doctor_id,
                        'date' => $date,
                        'start_time' => $schedule->start_time,
                        'end_time' => $schedule->end_time,
                    ],
                    [
                        'is_booked' => false,
                    ]
                );

                if ($availability->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        });

        return $createdCount;
    }

    private function generateDates(
        Carbon $startDate,
        Carbon $endDate,
        string $repeatType
    ): array {
        $dates = [];

        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            $dates[] = $currentDate->format('Y-m-d');

            $currentDate = match ($repeatType) {
                'once' => $endDate->copy()->addDay(),
                'daily' => $currentDate->copy()->addDay(),
                'weekly' => $currentDate->copy()->addWeek(),
                'monthly' => $currentDate->copy()->addMonthNoOverflow(),

                default => throw new InvalidArgumentException(
                    "Invalid repeat type: {$repeatType}"
                ),
            };
        }

        return array_values(array_unique($dates));
    }
}