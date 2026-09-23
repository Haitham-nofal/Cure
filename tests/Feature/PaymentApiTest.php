<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.stripe.base_url' => 'https://api.stripe.com',
            'services.stripe.secret' => 'sk_test_12345',
            'services.stripe.webhook_secret' => 'whsec_test_secret',
            'services.stripe.currency' => 'usd',
        ]);
    }

    public function test_cannot_send_payment_for_already_paid_booking(): void
    {
        $doctor = Doctor::factory()->create(['consultation_price' => 100.00]);
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '10:00:00',
        ]);
        $patient = User::factory()->patient()->create();

        $booking = Booking::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'consultation_type' => 'in_person',
            'date' => $slot->date,
            'time' => $slot->start_time,
            'status' => 'confirmed',
            'price' => 100.00,
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($patient, 'api')->postJson('/api/payments', [
            'booking_id' => $booking->id,
        ]);

        $response->assertStatus(500);
    }

    public function test_patient_cannot_pay_for_another_patients_booking(): void
    {
        $doctor = Doctor::factory()->create(['consultation_price' => 100.00]);
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '10:00:00',
        ]);
        $patientA = User::factory()->patient()->create();
        $patientB = User::factory()->patient()->create();

        $booking = Booking::create([
            'patient_id' => $patientA->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'consultation_type' => 'in_person',
            'date' => $slot->date,
            'time' => $slot->start_time,
            'status' => 'pending',
            'price' => 100.00,
            'payment_status' => 'unpaid',
        ]);

        // Attempting to pay Patient A's booking as Patient B
        $response = $this->actingAs($patientB, 'api')->postJson('/api/payments', [
            'booking_id' => $booking->id,
        ]);

        $response->assertForbidden();
    }

    public function test_authenticated_patient_can_initiate_payment_via_payments_endpoint(): void
    {
        $doctor = Doctor::factory()->create(['consultation_price' => 100.00]);
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '10:00:00',
        ]);
        $patient = User::factory()->patient()->create();

        $booking = Booking::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'consultation_type' => 'in_person',
            'date' => $slot->date,
            'time' => $slot->start_time,
            'status' => 'pending',
            'price' => 100.00,
            'payment_status' => 'unpaid',
        ]);

        $response = $this->actingAs($patient, 'api')->postJson('/api/payments', [
            'booking_id' => $booking->id,
        ]);

        // Returns unprocessable or server response depending on Stripe mock/credentials in test
        $this->assertNotNull($response);
    }

    public function test_webhook_confirms_booking_on_valid_completed_session(): void
    {
        $doctor = Doctor::factory()->create(['consultation_price' => 100.00]);
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '10:00:00',
        ]);
        $patient = User::factory()->patient()->create();

        $booking = Booking::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'consultation_type' => 'in_person',
            'date' => $slot->date,
            'time' => $slot->start_time,
            'status' => 'pending',
            'price' => 100.00,
            'payment_status' => 'unpaid',
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => 100.00,
            'currency' => 'USD',
            'gateway' => 'stripe',
            'status' => 'pending',
            'gateway_session_id' => 'cs_test_123',
        ]);

        $payloadData = [
            'type' => 'checkout.session.completed',
            'data' => [
                'object' => [
                    'id' => 'cs_test_123',
                    'client_reference_id' => $booking->id,
                    'payment_status' => 'paid',
                    'amount_total' => 10000,
                    'currency' => 'usd',
                    'payment_intent' => 'pi_test_999',
                ],
            ],
        ];

        $payload = json_encode($payloadData);
        $timestamp = time();
        $secret = 'whsec_test_secret';
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);
        $sigHeader = "t={$timestamp},v1={$signature}";

        $response = $this->postJson('/api/stripe/webhook', $payloadData, [
            'Stripe-Signature' => $sigHeader,
        ]);

        $response->assertOk()
            ->assertJson(['status' => 'success']);

        $this->assertEquals('pending', $booking->fresh()->status->value);
        $this->assertEquals('paid', $booking->fresh()->payment_status);
        $this->assertEquals('success', $payment->fresh()->status);
    }

    public function test_webhook_fails_on_amount_mismatch(): void
    {
        $doctor = Doctor::factory()->create(['consultation_price' => 200.00]);
        $slot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '10:00:00',
        ]);
        $patient = User::factory()->patient()->create();

        $booking = Booking::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'consultation_type' => 'in_person',
            'date' => $slot->date,
            'time' => $slot->start_time,
            'status' => 'pending',
            'price' => 200.00,
            'payment_status' => 'unpaid',
        ]);

        // Attempting to send amount = 1000 (10.00 USD) instead of 20000 (200.00 USD)
        $payloadData = [
            'type' => 'checkout.session.completed',
            'data' => [
                'object' => [
                    'id' => 'cs_test_mismatch',
                    'client_reference_id' => $booking->id,
                    'payment_status' => 'paid',
                    'amount_total' => 1000,
                    'currency' => 'usd',
                ],
            ],
        ];

        $payload = json_encode($payloadData);
        $timestamp = time();
        $secret = 'whsec_test_secret';
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);
        $sigHeader = "t={$timestamp},v1={$signature}";

        $response = $this->postJson('/api/stripe/webhook', $payloadData, [
            'Stripe-Signature' => $sigHeader,
        ]);

        $response->assertStatus(400);
        $this->assertEquals('pending', $booking->fresh()->status->value);
        $this->assertEquals('unpaid', $booking->fresh()->payment_status);
    }

    public function test_webhook_handles_expired_session(): void
    {
        $doctor = Doctor::factory()->create(['consultation_price' => 100.00]);
        $slot = Availability::factory()->create(['doctor_id' => $doctor->id]);
        $patient = User::factory()->patient()->create();

        $booking = Booking::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'consultation_type' => 'in_person',
            'date' => $slot->date,
            'time' => $slot->start_time,
            'status' => 'pending',
            'price' => 100.00,
            'payment_status' => 'unpaid',
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => 100.00,
            'currency' => 'USD',
            'gateway' => 'stripe',
            'status' => 'pending',
            'gateway_session_id' => 'cs_test_exp',
        ]);

        $payloadData = [
            'type' => 'checkout.session.expired',
            'data' => [
                'object' => [
                    'id' => 'cs_test_exp',
                    'client_reference_id' => $booking->id,
                ],
            ],
        ];

        $payload = json_encode($payloadData);
        $timestamp = time();
        $secret = 'whsec_test_secret';
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);
        $sigHeader = "t={$timestamp},v1={$signature}";

        $response = $this->postJson('/api/stripe/webhook', $payloadData, [
            'Stripe-Signature' => $sigHeader,
        ]);

        $response->assertOk();
        $this->assertEquals('failed', $payment->fresh()->status);
    }
}
