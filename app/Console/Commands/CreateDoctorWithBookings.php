<?php

namespace App\Console\Commands;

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
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

#[Signature('doctor:create-with-bookings {--name=Dr. Omar Khaled : The doctor name} {--email=doctor.omar@cure.com : The doctor email} {--phone=+201012345678 : The doctor phone} {--specialist=Orthopedic Surgeon : Specialist name} {--price=130.00 : Consultation price}')]
#[Description('Create a doctor user with availability slots and sample bookings')]
class CreateDoctorWithBookings extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = (string) $this->option('name');
        $email = (string) $this->option('email');
        $phone = (string) $this->option('phone');
        $specialistName = (string) $this->option('specialist');
        $price = (float) $this->option('price');

        $this->info("Creating/updating doctor: {$name} ({$email})...");

        $password = Hash::make('Password123!');

        // 1. User
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'phone' => $phone,
                'password' => $password,
                'birth_date' => '1984-07-22',
                'gender' => 'male',
                'country' => 'Egypt',
                'language' => 'ar',
                'profile_image' => 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=0284C7&color=fff',
                'role' => 'doctor',
                'is_active' => true,
            ]
        );

        if (! $user->is_active || $user->role !== 'doctor') {
            $user->update([
                'is_active' => true,
                'role' => 'doctor',
            ]);
        }

        // 2. Online Status
        UserOnlineStatus::firstOrCreate(
            ['user_id' => $user->id],
            [
                'is_online' => true,
                'last_seen_at' => now(),
                'socket_id' => Str::random(16),
            ]
        );

        // 3. Specialist
        $specialist = Specialist::where('name', $specialistName)->first()
            ?? Specialist::firstOrCreate(
                ['name' => $specialistName],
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
                'consultation_price' => $price,
                'latitude' => 30.0444,
                'longitude' => 31.2357,
                'opening_hours' => 'Sun-Thu 10:00 AM - 06:00 PM',
                'rating_avg' => 4.95,
                'ratings_count' => 24,
            ]
        );

        // 5. Patient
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

        // 6. Availability Slots
        $today = Carbon::today();
        $offsets = [-1, 0, 1, 2, 3, 4];
        $hours = [9, 10, 11, 14, 15, 16];

        foreach ($offsets as $dayOffset) {
            $date = $today->copy()->addDays($dayOffset)->format('Y-m-d');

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

        // 7. Bookings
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

            $existingBooking = Booking::where('slot_id', $slot->id)->first();
            if ($existingBooking) {
                continue;
            }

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

        $this->info('Doctor and bookings created successfully!');
        $this->line("Doctor User ID: {$user->id}");
        $this->line("Doctor Profile ID: {$doctor->id}");
        $this->line("Email: {$user->email}");
        $this->line('Password: Password123!');
        $this->line("Specialist: {$specialist->name}");
        $this->line('Total Bookings: '.$doctor->bookings()->count());
        $this->line('Total Slots: '.$doctor->availabilities()->count());

        $bookingsData = $doctor->bookings()->with('patient')->get()->map(function ($b) {
            return [
                'ID' => substr($b->id, 0, 8).'...',
                'Patient' => $b->patient?->name,
                'Date' => $b->date?->format('Y-m-d'),
                'Time' => $b->time,
                'Type' => $b->consultation_type,
                'Status' => $b->status,
                'Payment' => $b->payment_status,
            ];
        })->toArray();

        $this->table(['ID', 'Patient', 'Date', 'Time', 'Type', 'Status', 'Payment'], $bookingsData);

        return self::SUCCESS;
    }
}
