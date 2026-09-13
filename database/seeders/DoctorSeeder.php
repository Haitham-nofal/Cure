<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Specialist;
use App\Models\User;
use App\Models\UserOnlineStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('Password123!');
        $specialists = Specialist::all();

        $demoDoctors = [
            [
                'name' => 'Dr. Alexander Bennett',
                'email' => 'doctor.bennett@cure.com',
                'phone' => '+10000000010',
                'specialist' => 'Cardiologist',
                'experience' => '15 years of clinical cardiology',
                'education' => 'MD - Harvard Medical School, Cardiology Fellowship - Cleveland Clinic',
                'price' => 150.00,
                'lat' => 40.7128,
                'lng' => -74.0060,
                'rating_avg' => 4.9,
                'ratings_count' => 84,
            ],
            [
                'name' => 'Dr. Elena Rostova',
                'email' => 'doctor.rostova@cure.com',
                'phone' => '+10000000011',
                'specialist' => 'Dermatologist',
                'experience' => '10 years in clinical and cosmetic dermatology',
                'education' => 'MD - Johns Hopkins University School of Medicine',
                'price' => 120.00,
                'lat' => 40.7282,
                'lng' => -73.9942,
                'rating_avg' => 4.8,
                'ratings_count' => 62,
            ],
            [
                'name' => 'Dr. Marcus Thorne',
                'email' => 'doctor.thorne@cure.com',
                'phone' => '+10000000012',
                'specialist' => 'Pediatrician',
                'experience' => '12 years in child health and neonatology',
                'education' => 'MBBS - Oxford University, MD - Stanford University',
                'price' => 100.00,
                'lat' => 40.7589,
                'lng' => -73.9851,
                'rating_avg' => 4.95,
                'ratings_count' => 110,
            ],
            [
                'name' => 'Dr. Maya Patel',
                'email' => 'doctor.patel@cure.com',
                'phone' => '+10000000013',
                'specialist' => 'Neurologist',
                'experience' => '8 years in neurology and headache disorders',
                'education' => 'MD - Columbia University College of Physicians',
                'price' => 175.00,
                'lat' => 40.7484,
                'lng' => -73.9857,
                'rating_avg' => 4.75,
                'ratings_count' => 45,
            ],
        ];

        foreach ($demoDoctors as $docData) {
            $user = User::firstOrCreate(
                ['email' => $docData['email']],
                [
                    'name' => $docData['name'],
                    'phone' => $docData['phone'],
                    'password_hash' => $password,
                    'birth_date' => '1980-04-12',
                    'gender' => 'male',
                    'country' => 'United States',
                    'language' => 'en',
                    'profile_image' => 'https://ui-avatars.com/api/?name='.urlencode($docData['name']).'&background=3B82F6&color=fff',
                    'role' => 'doctor',
                ]
            );

            UserOnlineStatus::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'is_online' => true,
                    'last_seen_at' => now(),
                    'socket_id' => Str::random(16),
                ]
            );

            $specialist = $specialists->firstWhere('name', $docData['specialist']) ?? $specialists->first();

            Doctor::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'specialist_id' => $specialist->id,
                    'about' => 'Compassionate and dedicated medical specialist committed to delivering evidence-based patient-centered consultations.',
                    'experience' => $docData['experience'],
                    'education' => $docData['education'],
                    'certificates' => 'National Board of Medical Examiners, License #DOC-'.rand(10000, 99999),
                    'languages' => 'English, Spanish',
                    'consultation_price' => $docData['price'],
                    'latitude' => $docData['lat'],
                    'longitude' => $docData['lng'],
                    'opening_hours' => 'Mon-Fri 09:00 AM - 05:00 PM',
                    'rating_avg' => $docData['rating_avg'],
                    'ratings_count' => $docData['ratings_count'],
                ]
            );
        }
    }
}
