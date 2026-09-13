<?php

namespace Database\Factories;

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'patient_id' => User::factory()->patient(),
            'doctor_id' => Doctor::factory(),
            'slot_id' => Availability::factory()->booked(),
            'consultation_type' => fake()->randomElement(['video', 'audio', 'in_person']),
            'date' => fake()->dateTimeBetween('now', '+7 days')->format('Y-m-d'),
            'time' => fake()->time('H:i:00'),
            'status' => fake()->randomElement(['pending', 'confirmed', 'completed', 'cancelled', 'rescheduled', 'rejected', 'expired']),
            'price' => fake()->randomFloat(2, 50, 200),
            'payment_status' => fake()->randomElement(['unpaid', 'paid', 'failed', 'refunded']),
            'cancelled_by' => null,
            'cancel_reason' => null,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancelled_by' => 'patient',
            'cancel_reason' => 'Emergency schedule conflict',
        ]);
    }
}
