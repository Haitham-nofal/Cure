<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_patient_can_book_appointment_via_bookings_endpoint(): void
    {
        $doctor = Doctor::factory()->create([
            'consultation_price' => 120.00,
        ]);

        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '11:00:00',
            'end_time' => '11:45:00',
            'is_booked' => false,
        ]);

        $patient = User::factory()->patient()->create();

        $response = $this->actingAs($patient, 'sanctum')->postJson('/api/bookings', [
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'consultation_type' => 'in_person',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'patient_id',
                    'doctor' => [
                        'id',
                        'name',
                        'specialist',
                        'profile_image',
                    ],
                    'slot' => [
                        'id',
                        'date',
                        'start_time',
                        'end_time',
                    ],
                    'consultation_type',
                    'date',
                    'time',
                    'status',
                    'price',
                    'payment_status',
                    'created_at',
                ],
                'message',
            ]);

        $this->assertEquals(120.00, $response->json('data.price'));
        $this->assertEquals('pending', $response->json('data.status'));
        $this->assertEquals('unpaid', $response->json('data.payment_status'));
        $this->assertEquals('in_person', $response->json('data.consultation_type'));

        // Assert database state
        $this->assertDatabaseHas('availabilities', [
            'id' => $slot->id,
            'is_booked' => true,
        ]);

        $this->assertDatabaseHas('bookings', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'status' => 'pending',
            'price' => 120.00,
        ]);
    }

    public function test_authenticated_patient_can_book_via_doctor_book_endpoint(): void
    {
        $doctor = Doctor::factory()->create();
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => false,
        ]);

        $patient = User::factory()->patient()->create();

        $response = $this->actingAs($patient, 'sanctum')->postJson('/api/doctor/'.$doctor->id.'/book', [
            'slot_id' => $slot->id,
            'consultation_type' => 'video',
        ]);

        $response->assertCreated();
        $this->assertEquals('video', $response->json('data.consultation_type'));
        $this->assertTrue((bool) $slot->fresh()->is_booked);
    }

    public function test_unauthenticated_user_cannot_book_appointment(): void
    {
        $doctor = Doctor::factory()->create();
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => false,
        ]);

        $response = $this->postJson('/api/bookings', [
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
        ]);

        $response->assertUnauthorized();
    }

    public function test_cannot_book_already_booked_slot(): void
    {
        $doctor = Doctor::factory()->create();
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => true,
        ]);

        $patient = User::factory()->patient()->create();

        $response = $this->actingAs($patient, 'sanctum')->postJson('/api/bookings', [
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'This time slot is already booked.',
            ]);
    }

    public function test_cannot_book_slot_belonging_to_another_doctor(): void
    {
        $doctorA = Doctor::factory()->create();
        $doctorB = Doctor::factory()->create();

        $slotA = Availability::factory()->create([
            'doctor_id' => $doctorA->id,
            'is_booked' => false,
        ]);

        $patient = User::factory()->patient()->create();

        $response = $this->actingAs($patient, 'sanctum')->postJson('/api/bookings', [
            'doctor_id' => $doctorB->id,
            'slot_id' => $slotA->id,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Selected time slot does not belong to this doctor.',
            ]);
    }

    public function test_booking_validation_errors_for_missing_fields(): void
    {
        $patient = User::factory()->patient()->create();

        $response = $this->actingAs($patient, 'sanctum')->postJson('/api/bookings', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['doctor_id', 'slot_id']);
    }

    public function test_cannot_book_past_slot(): void
    {
        $doctor = Doctor::factory()->create();
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::yesterday()->format('Y-m-d'),
            'start_time' => '10:00:00',
            'is_booked' => false,
        ]);

        $patient = User::factory()->patient()->create();

        $response = $this->actingAs($patient, 'sanctum')->postJson('/api/bookings', [
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Cannot book a time slot in the past.',
            ]);
    }
}
