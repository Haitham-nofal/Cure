<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Services\GenerateAvailabilitiesFromSchedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $generator = app(GenerateAvailabilitiesFromSchedule::class);

        $doctors = Doctor::query()->get();

        foreach ($doctors as $doctor) {
            $startDate = Carbon::tomorrow()->startOfDay();
            $repeatUntil = $startDate->copy()->addDays(30);

            $schedule = DoctorSchedule::firstOrCreate(
                [
                    'doctor_id' => $doctor->id,
                    'start_date' => $startDate->toDateString(),
                    'start_time' => '09:00:00',
                    'end_time' => '17:00:00',
                    'repeat_type' => 'daily',
                    'repeat_until' => $repeatUntil->toDateString(),
                ],
                [
                    'is_active' => true,
                ]
            );

            $generator->handle($schedule);
        }
    }
}