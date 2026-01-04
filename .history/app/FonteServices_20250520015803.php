<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FonteServices
{
    protected $baseUrl;
    protected $token;

    public function __construct()
    {
        $this->baseUrl = config('services.fonte.base_url');
        $this->token = config('services.fonte.token');
    }

    public function sendWhatsappMessage($phone, $message)
    {
        $response = Http::withToken($this->token)
            ->post("{$this->baseUrl}/api/send-whatsapp", [
                'phone' => $phone,
                'message' => $message,
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [
            'status' => 'error',
            'message' => 'Failed to send WhatsApp message',
            'http_code' => $response->status()
        ];
    }
}
