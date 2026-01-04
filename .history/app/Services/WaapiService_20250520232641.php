<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WaapiService
{
    protected $apiToken;
    protected $instanceId;

    public function __construct()
    {
        $this->apiToken = env('WAAPI_TOKEN');
        $this->instanceId = env('WAAPI_INSTANCE_ID');
    }

    public function sendMessage($to, $message)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post("https://waapi.app/api/v1/instances/{$this->instanceId}/send/text", [
            'to' => $to,
            'message' => $message,
        ]);

        return $response->json();
    }
}
