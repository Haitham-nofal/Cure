<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected string $baseUrl;

    protected string $phoneNumberId;

    protected string $token;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->baseUrl = config('services.whatsapp.base_url');
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');
        $this->token = config('services.whatsapp.access_token');
    }

    public function sendOtp(string $phone, string|int $code): Response
    {
        return Http::withToken($this->token)
            ->connectTimeout(5)
            ->timeout(5)
            ->post("{$this->baseUrl}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $phone,
                'type' => 'text',
                'text' => [
                    'preview_url' => false,
                    'body' => "Your code is {$code}",
                ],
            ]);
    }
}
