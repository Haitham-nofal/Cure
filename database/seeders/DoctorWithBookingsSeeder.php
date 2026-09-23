<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Rating;
use App\Models\Specialist;
use App\Models\User;
use App\Models\UserOnlineStatus;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DoctorWithBookingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('Password123!');

        // 1. Create or retrieve the Doctor User
        $user = User::firstOrCreate(
            ['email' => 'doctor.omar@cure.com'],
            [
                'name' => 'Dr. Omar Khaled',
                'phone' => '+201012345678',
                'password' => $password,
                'birth_date' => '1984-07-22',
                'gender' => 'male',
                'country' => 'Egypt',
                'language' => 'ar',
                'profile_image' => 'https://ui-avatars.com/api/?name=Dr+Omar+Khaled&background=0284C7&color=fff',
                'role' => 'doctor',
                'is_active' => true,
            ]
        );

        // Ensure active status if user already existed
        if (! $user->is_active) {
            $user->update(['is_active' => true]);
        }

        // 2. Online status
        UserOnlineStatus::firstOrCreate(
            ['user_id' => $user->id],
            [
                'is_online' => true,
                'last_seen_at' => now(),
                'socket_id' => Str::random(16),
            ]
        );

        // 3. Specialist
        $specialist = Specialist::where('name', 'Orthopedic Surgeon')->first()
            ?? Specialist::firstOrCreate(
                ['name' => 'Orthopedic Surgeon'],
                ['icone' => 'bone']
            );

        // 4. Doctor Profile
        $doctor = Doctor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'specialist_id' => $specialist->id,
                'about' => 'استشاري جراحة العظام والمفاصل والطب الرياضي، خبرة أكثر من 14 عاماً في مناظير المفاصل وعلاج إصابات الملاعب المتقدمة وجراحات العمود الفقري.',
                'experience' => '14 years in orthopedic surgery & sports injuries',
                'education' => 'دكتوراه جراحة العظام - كلية الطب، زميل كلية الجراحين الملكية البريطانية',
                'certificates' => 'ترخيص مزاولة مهنة استشاري #DOC-77889، البورد المصري لجراحة العظام',
                'languages' => 'Arabic, English',
                'consultation_price' => 130.00,
                'latitude' => 30.0444,
                'longitude' => 31.2357,
                'opening_hours' => 'Sun-Thu 10:00 AM - 06:00 PM',
                'rating_avg' => 4.95,
                'ratings_count' => 24,
            ]
        );

        // 5. Ensure Patients exist to book with this doctor
        $primaryPatient = User::where('email', 'patient@cure.com')->first();
        if (! $primaryPatient) {
            $primaryPatient = User::firstOrCreate(
                ['email' => 'patient@cure.com'],
                [
                    'name' => 'Sarah Johnson',
                    'phone' => '+10000000001',
                    'password' => $password,
                    'birth_date' => '1995-06-20',
                    'gender' => 'female',
                    'country' => 'United States',
                    'language' => 'en',
                    'profile_image' => 'https://ui-avatars.com/api/?name=Sarah+Johnson&background=10B981&color=fff',
                    'role' => 'patient',
                    'is_active' => true,
                ]
            );
        }

        $otherPatients = User::where('role', 'patient')
            ->where('id', '!=', $primaryPatient->id)
            ->take(5)
            ->get();

        // 6. Generate Availability Slots (Past and Future)
        $createdSlots = [];
        $today = Carbon::today();

        // Slots: -1 day (past), today, +1 day, +2 days, +3 days, +4 days
        $offsets = [-1, 0, 1, 2, 3, 4];
        $hours = [9, 10, 11, 14, 15, 16];

        foreach ($offsets as $dayOffset) {
            $date = $today->copy()->addDays($dayOffset)->format('Y-m-d');

            foreach ($hours as $hour) {
                $slot = Availability::firstOrCreate(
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

                $createdSlots[] = $slot;
            }
        }

        // 7. Create diverse Bookings for this Doctor
        $bookingScenarios = [
            [
                'dayOffset' => -1,
                'hour' => 10,
                'patient' => $primaryPatient,
                'type' => 'in_person',
                'status' => 'completed',
                'payment_status' => 'paid',
                'rating' => 5,
                'comment' => 'دكتور ممتاز وخلوق جداً، استمع لشكواي بدقة وشرح خطة العلاج والتأهيل خطوة بخطوة.',
            ],
            [
                'dayOffset' => 1,
                'hour' => 10,
                'patient' => $primaryPatient,
                'type' => 'video',
                'status' => 'confirmed',
                'payment_status' => 'paid',
            ],
            [
                'dayOffset' => 1,
                'hour' => 14,
                'patient' => $otherPatients->first() ?? $primaryPatient,
                'type' => 'audio',
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ],
            [
                'dayOffset' => 2,
                'hour' => 11,
                'patient' => $otherPatients->skip(1)->first() ?? $primaryPatient,
                'type' => 'video',
                'status' => 'confirmed',
                'payment_status' => 'paid',
            ],
            [
                'dayOffset' => 3,
                'hour' => 15,
                'patient' => $primaryPatient,
                'type' => 'in_person',
                'status' => 'cancelled',
                'payment_status' => 'unpaid',
                'cancelled_by' => 'patient',
                'cancel_reason' => 'ظرف طارئ واعتذار عن الموعد وتأجيله للأسبوع القادم',
            ],
        ];

        foreach ($bookingScenarios as $scenario) {
            $targetDate = $today->copy()->addDays($scenario['dayOffset'])->format('Y-m-d');
            $targetTime = sprintf('%02d:00:00', $scenario['hour']);

            $slot = Availability::where('doctor_id', $doctor->id)
                ->where('date', $targetDate)
                ->where('start_time', $targetTime)
                ->first();

            if (! $slot) {
                continue;
            }

            // Check if booking already exists for this slot
            $existingBooking = Booking::where('slot_id', $slot->id)->first();
            if ($existingBooking) {
                continue;
            }

            // Mark slot as booked
            $slot->update(['is_booked' => true]);

            $booking = Booking::create([
                'patient_id' => $scenario['patient']->id,
                'doctor_id' => $doctor->id,
                'slot_id' => $slot->id,
                'consultation_type' => $scenario['type'],
                'date' => $slot->date,
                'time' => $slot->start_time,
                'status' => $scenario['status'],
                'price' => $doctor->consultation_price,
                'payment_status' => $scenario['payment_status'],
                'cancelled_by' => $scenario['cancelled_by'] ?? null,
                'cancel_reason' => $scenario['cancel_reason'] ?? null,
            ]);

            // If paid, create payment record
            if ($scenario['payment_status'] === 'paid') {
                $paymentMethod = PaymentMethod::where('patient_id', $booking->patient_id)->first();

                Payment::firstOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'amount' => $booking->price,
                        'currency' => 'USD',
                        'gateway' => 'stripe',
                        'status' => 'success',
                        'gateway_session_id' => 'cs_test_'.Str::random(24),
                        'payment_method_id' => $paymentMethod?->id,
                        'gateway_payment_id' => 'pi_'.Str::random(24),
                        'paid_at' => now(),
                        'failed_at' => null,
                        'metadata' => [
                            'consultation_type' => $booking->consultation_type,
                            'patient_name' => $booking->patient->name,
                        ],
                    ]
                );
            }

            // If rating provided, create rating record
            if (! empty($scenario['rating'])) {
                Rating::firstOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'doctor_id' => $doctor->id,
                        'patient_id' => $booking->patient_id,
                        'rating' => $scenario['rating'],
                        'comment' => $scenario['comment'] ?? 'استشارة ممتازة ومفيدة جداً.',
                    ]
                );
            }
        }
    }
}
