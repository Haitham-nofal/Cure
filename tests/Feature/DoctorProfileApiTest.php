<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Doctor;
use App\Models\Favorite;
use App\Models\Rating;
use App\Models\Specialist;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorProfileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_doctor_profile_successfully(): void
    {
        $specialist = Specialist::factory()->create(['name' => 'Cardiologist']);
        $user = User::factory()->doctor()->create([
            'name' => 'Dr. Jessica Turner',
            'email' => 'jessica@cure.com',
            'phone' => '+1234567890',
            'gender' => 'female',
        ]);

        $doctor = Doctor::factory()->create([
            'user_id' => $user->id,
            'specialist_id' => $specialist->id,
            'about' => 'Experienced cardiologist focusing on patient well-being.',
            'experience' => '10+ years',
            'education' => 'MD - Harvard Medical School',
            'certificates' => 'Board Certified in Cardiology',
            'languages' => 'English, Arabic, Spanish',
            'consultation_price' => 150.00,
            'opening_hours' => 'Mon-Fri 09:00 AM - 05:00 PM',
            'latitude' => 30.044420,
            'longitude' => 31.235712,
            'rating_avg' => 4.85,
            'ratings_count' => 12,
        ]);

        $patient = User::factory()->patient()->create(['name' => 'Ahmed Ali']);

        // Create an availability slot
        Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '09:45:00',
            'is_booked' => false,
        ]);

        // Create a rating
        Rating::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'rating' => 5,
            'comment' => 'Excellent doctor and very attentive!',
        ]);

        $response = $this->getJson('/api/doctor/'.$doctor->id);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'user_id',
                    'name',
                    'email',
                    'phone',
                    'profile_image',
                    'gender',
                    'specialist' => [
                        'id',
                        'name',
                    ],
                    'about',
                    'experience',
                    'education',
                    'certificates',
                    'languages',
                    'consultation_price',
                    'rating_avg',
                    'ratings_count',
                    'patients_count',
                    'opening_hours',
                    'location' => [
                        'latitude',
                        'longitude',
                    ],
                    'distance',
                    'is_favorite',
                    'available_slots' => [
                        '*' => [
                            'id',
                            'date',
                            'start_time',
                            'end_time',
                            'is_booked',
                        ],
                    ],
                    'reviews' => [
                        '*' => [
                            'id',
                            'rating',
                            'comment',
                            'created_at',
                            'created_at_human',
                            'patient' => [
                                'id',
                                'name',
                                'profile_image',
                            ],
                        ],
                    ],
                ],
            ]);

        $response->assertJsonPath('data.name', 'Dr. Jessica Turner');
        $response->assertJsonPath('data.specialist.name', 'Cardiologist');
        $this->assertEquals(150.00, $response->json('data.consultation_price'));
        $response->assertJsonPath('data.is_favorite', false);
        $this->assertCount(3, $response->json('data.languages'));
        $this->assertCount(1, $response->json('data.available_slots'));
        $this->assertCount(1, $response->json('data.reviews'));
    }

    public function test_returns_404_when_doctor_not_found(): void
    {
        $nonExistentId = '00000000-0000-0000-0000-000000000000';

        $response = $this->getJson('/api/doctor/'.$nonExistentId);

        $response->assertNotFound()
            ->assertJson([
                'message' => 'Doctor not found.',
            ]);
    }

    public function test_calculates_distance_when_coordinates_provided(): void
    {
        $doctor = Doctor::factory()->create([
            'latitude' => 30.0444,
            'longitude' => 31.2357,
        ]);

        $response = $this->getJson('/api/doctor/'.$doctor->id.'?latitude=30.0500&longitude=31.2400');

        $response->assertOk();
        $distance = $response->json('data.distance');

        $this->assertNotNull($distance);
        $this->assertArrayHasKey('km', $distance);
        $this->assertArrayHasKey('formatted', $distance);
        $this->assertGreaterThan(0, $distance['km']);
        $this->assertStringContainsString('km', $distance['formatted']);
    }

    public function test_favorite_status_for_authenticated_patient(): void
    {
        $doctor = Doctor::factory()->create();
        $patient = User::factory()->patient()->create();

        Favorite::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        // When authenticated as the patient who favorited
        $response = $this->actingAs($patient, 'sanctum')->getJson('/api/doctor/'.$doctor->id);
        $response->assertOk();
        $this->assertTrue($response->json('data.is_favorite'));

        // When authenticated as a different patient
        $anotherPatient = User::factory()->patient()->create();
        $response2 = $this->actingAs($anotherPatient, 'sanctum')->getJson('/api/doctor/'.$doctor->id);
        $response2->assertOk();
        $this->assertFalse($response2->json('data.is_favorite'));

        // When unauthenticated
        $response3 = $this->getJson('/api/doctor/'.$doctor->id);
        $response3->assertOk();
        $this->assertFalse($response3->json('data.is_favorite'));
    }

    public function test_available_slots_filters_by_date_and_excludes_booked(): void
    {
        $doctor = Doctor::factory()->create();
        $targetDate = '2026-11-20';
        $otherDate = '2026-11-21';

        // Slot 1: target date, unbooked (should appear)
        Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => $targetDate,
            'start_time' => '10:00:00',
            'end_time' => '10:45:00',
            'is_booked' => false,
        ]);

        // Slot 2: target date, booked (should be excluded)
        Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => $targetDate,
            'start_time' => '11:00:00',
            'end_time' => '11:45:00',
            'is_booked' => true,
        ]);

        // Slot 3: other date, unbooked (should be excluded when filtered by target date)
        Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => $otherDate,
            'start_time' => '12:00:00',
            'end_time' => '12:45:00',
            'is_booked' => false,
        ]);

        $response = $this->getJson('/api/doctor/'.$doctor->id.'?date='.$targetDate);

        $response->assertOk();
        $slots = $response->json('data.available_slots');

        $this->assertCount(1, $slots);
        $this->assertEquals($targetDate, $slots[0]['date']);
        $this->assertEquals('10:00 AM', $slots[0]['start_time']);
        $this->assertFalse($slots[0]['is_booked']);
    }
}
