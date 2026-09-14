<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patient = User::where('email', 'patient@cure.com')->first();
        $doctors = Doctor::all();

        if (! $patient || $doctors->isEmpty()) {
            return;
        }

        foreach ($doctors as $index => $doctor) {
            $slot = Availability::where('doctor_id', $doctor->id)
                ->where('is_booked', false)
                ->first();

            if (! $slot) {
                continue;
            }

            $slot->update(['is_booked' => true]);

            $statuses = ['confirmed', 'completed', 'pending', 'cancelled'];
            $status = $statuses[$index % count($statuses)];

            Booking::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'slot_id' => $slot->id,
                'consultation_type' => 'video',
                'date' => $slot->date,
                'time' => $slot->start_time,
                'status' => $status,
                'price' => $doctor->consultation_price,
                'payment_status' => in_array($status, ['confirmed', 'completed']) ? 'paid' : 'unpaid',
                'cancelled_by' => $status === 'cancelled' ? 'patient' : null,
                'cancel_reason' => $status === 'cancelled' ? 'Prior commitment' : null,
            ]);
        }
    }
}
