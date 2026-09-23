<?php

namespace App\Services;

use App\Interfaces\PaymentGatewayInterface;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StripePaymentService extends BasePaymentService implements PaymentGatewayInterface
{
    protected mixed $api_key;

    public function __construct()
    {
        $this->base_url = config('services.stripe.base_url', 'https://api.stripe.com');
        $this->api_key = config('services.stripe.secret');
        $this->header = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => 'Bearer '.$this->api_key,
        ];
    }

    public function sendPayment(Booking $booking): array
    {
        // 1. Prevent double-payment if booking is already paid
        if ($booking->payment_status === 'paid') {
            return [
                'success' => false,
                'message' => 'Booking is already paid.',
            ];
        }

        $data = $this->formatData($booking);
        $response = $this->buildRequest('POST', '/v1/checkout/sessions', $data, 'form_params');
        $responseData = $response->getData(true);

        if ($responseData['success'] ?? false) {
            $session = $responseData['data'];
            $currency = strtoupper(config('services.stripe.currency', 'usd'));

            // 2. Safely create or update payment record using Model instance
            Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'amount' => $booking->price,
                    'currency' => $currency,
                    'gateway' => 'stripe',
                    'status' => 'pending',
                    'gateway_session_id' => $session['id'],
                ]
            );

            return [
                'success' => true,
                'url' => $session['url'],
                'session_id' => $session['id'],
            ];
        }

        return [
            'success' => false,
            'message' => $responseData['message'] ?? 'Failed to initiate payment session.',
        ];
    }

    public function callBack(Request $request): bool
    {
        $sessionId = $request->get('session_id');
        if (! $sessionId) {
            return false;
        }

        $response = $this->buildRequest('GET', '/v1/checkout/sessions/'.$sessionId);
        $responseData = $response->getData(true);

        return ($responseData['success'] ?? false) && ($responseData['data']['payment_status'] ?? '') === 'paid';
    }

    public function formatData(Booking $booking): array
    {
        $currency = strtolower(config('services.stripe.currency', 'usd'));
        $successUrl = config('services.stripe.success_url', '/api/payment/callback');
        $cancelUrl = config('services.stripe.cancel_url', '/api/payment/callback');

        return [
            'success_url' => url("{$successUrl}?session_id={CHECKOUT_SESSION_ID}"),
            'cancel_url' => url("{$cancelUrl}?status=cancelled"),
            'client_reference_id' => (string) $booking->id,
            'metadata' => [
                'booking_id' => (string) $booking->id,
            ],
            'line_items' => [
                [
                    'price_data' => [
                        'unit_amount' => (int) round($booking->price * 100),
                        'currency' => $currency,
                        'product_data' => [
                            'name' => 'Doctor Appointment - Dr. '.($booking->doctor?->user?->name ?? 'Specialist'),
                            'description' => "Consultation on {$booking->date->format('Y-m-d')} at {$booking->time}",
                        ],
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
        ];
    }

    public function handleWebhook(Request $request): bool
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        if (! $secret || ! $sigHeader || ! $this->verifySignature($payload, $sigHeader, $secret)) {
            Log::warning('Stripe webhook signature verification failed.');

            return false;
        }

        $event = json_decode($payload, true);
        if (! $event || ! isset($event['type'])) {
            return false;
        }

        $eventType = $event['type'];

        if ($eventType === 'checkout.session.completed') {
            return $this->handleCheckoutSessionCompleted($event['data']['object'] ?? []);
        }

        if (in_array($eventType, ['checkout.session.expired', 'checkout.session.async_payment_failed'], true)) {
            return $this->handleCheckoutSessionFailed($event['data']['object'] ?? []);
        }

        return true;
    }

    protected function handleCheckoutSessionCompleted(array $session): bool
    {
        $bookingId = $session['client_reference_id'] ?? ($session['metadata']['booking_id'] ?? null);
        if (! $bookingId) {
            return false;
        }

        // Verify payment status is strictly 'paid' (essential for async payment methods)
        if (($session['payment_status'] ?? '') !== 'paid') {
            Log::info("Checkout session completed for booking {$bookingId} but payment_status is not paid.");

            return true;
        }

        return DB::transaction(function () use ($bookingId, $session) {
            $booking = Booking::where('id', $bookingId)->lockForUpdate()->first();
            if (! $booking) {
                return false;
            }

            // Idempotency: early return if already paid
            if ($booking->payment_status === 'paid') {
                return true;
            }

            // Verify amount & currency
            $expectedAmount = (int) round((float) $booking->price * 100);
            $sessionAmount = (int) ($session['amount_total'] ?? 0);
            $expectedCurrency = strtolower(config('services.stripe.currency', 'usd'));
            $sessionCurrency = strtolower($session['currency'] ?? '');

            if ($sessionAmount !== $expectedAmount || $sessionCurrency !== $expectedCurrency) {
                Log::error("Stripe payment amount/currency mismatch for booking {$bookingId}. Expected {$expectedAmount} {$expectedCurrency}, got {$sessionAmount} {$sessionCurrency}");

                return false;
            }

            // Update Booking model
            $booking->update([
                'payment_status' => 'paid',
            ]);

            // Update Payment model using Model instance to ensure array casts work properly
            $payment = Payment::where('booking_id', $bookingId)->lockForUpdate()->first();
            $safeMetadata = [
                'session_id' => $session['id'] ?? null,
                'payment_intent' => $session['payment_intent'] ?? null,
                'payment_status' => $session['payment_status'] ?? null,
                'amount_total' => $session['amount_total'] ?? null,
                'currency' => $session['currency'] ?? null,
            ];

            if ($payment) {
                $payment->update([
                    'status' => 'success',
                    'gateway_payment_id' => $session['payment_intent'] ?? null,
                    'paid_at' => now(),
                    'metadata' => $safeMetadata,
                ]);
            }

            return true;
        });
    }

    protected function handleCheckoutSessionFailed(array $session): bool
    {
        $bookingId = $session['client_reference_id'] ?? ($session['metadata']['booking_id'] ?? null);
        if (! $bookingId) {
            return false;
        }

        return DB::transaction(function () use ($bookingId) {
            $booking = Booking::where('id', $bookingId)->lockForUpdate()->first();
            if (! $booking || $booking->payment_status === 'paid') {
                return true;
            }

            $payment = Payment::where('booking_id', $bookingId)->lockForUpdate()->first();
            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                    'failed_at' => now(),
                ]);
            }

            return true;
        });
    }

    protected function verifySignature(string $payload, string $sigHeader, string $secret): bool
    {
        $items = explode(',', $sigHeader);
        $timestamp = null;
        $signatures = [];

        foreach ($items as $item) {
            $parts = explode('=', trim($item), 2);
            if (count($parts) === 2) {
                if ($parts[0] === 't') {
                    $timestamp = $parts[1];
                } elseif ($parts[0] === 'v1') {
                    $signatures[] = $parts[1];
                }
            }
        }

        if (! $timestamp || empty($signatures)) {
            return false;
        }

        // 5-minute tolerance
        if (abs(time() - (int) $timestamp) > 300) {
            return false;
        }

        $signedPayload = "{$timestamp}.{$payload}";
        $expectedSignature = hash_hmac('sha256', $signedPayload, $secret);

        foreach ($signatures as $sig) {
            if (hash_equals($expectedSignature, $sig)) {
                return true;
            }
        }

        return false;
    }

    public function refundPayment(Booking $booking): bool
    {
        $payment = Payment::where('booking_id', $booking->id)
            ->where('status', 'success')
            ->first();

        if (! $payment || ! $payment->gateway_payment_id) {
            return false;
        }

        $response = $this->buildRequest('POST', '/v1/refunds', [
            'payment_intent' => $payment->gateway_payment_id,
        ], 'form_params');

        $responseData = $response->getData(true);

        if ($responseData['success'] ?? false) {
            $payment->update([
                'status' => 'refunded',
            ]);

            $booking->update([
                'payment_status' => 'refunded',
            ]);

            return true;
        }

        return false;
    }
}
