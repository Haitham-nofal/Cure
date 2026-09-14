<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = Doctor::all();

        foreach ($doctors as $doctor) {
            // Generate slots for the next 7 days
            for ($day = 1; $day <= 5; $day++) {
                $date = Carbon::now()->addDays($day)->format('Y-m-d');
                $hours = [9, 10, 11, 14, 15, 16];

                foreach ($hours as $hour) {
                    Availability::firstOrCreate(
                        [
                            'doctor_id' => $doctor->id,
                            'date' => $date,
                            'start_time' => sprintf('%02d:00:00', $hour),
                        ],
                        [
                            'end_time' => sprintf('%02d:45:00', $hour),
                            'is_booked' => false,
                        ]
                    );
                }
            }
        }
    }
}
