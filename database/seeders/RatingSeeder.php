<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Rating;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $completedBookings = Booking::where('status', 'completed')->get();

        foreach ($completedBookings as $booking) {
            Rating::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'doctor_id' => $booking->doctor_id,
                    'patient_id' => $booking->patient_id,
                    'rating' => 5,
                    'comment' => 'Exceptional consultation! Very knowledgeable, attentive, and provided clear diagnosis and treatment guidance.',
                ]
            );
        }
    }
}
