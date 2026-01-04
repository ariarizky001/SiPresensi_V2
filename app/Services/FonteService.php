<?php

namespace App\Services;

use GuzzleHttp\Client;

class FonteService
{
    protected $client;
    protected $token;

    public function __construct()
    {
        $this->token = config('services.fonnte.token'); // buat Simpan token di .env ( 15 mei 2025 )
        $this->client = new Client([
            'base_uri' => 'https://api.fonnte.com/',
        ]);
    }

    public function sendWhatsappMessage($target, $message)
    {
        try {
            $response = $this->client->post('send', [
                'headers' => [
                    'Authorization' => $this->token
                ],
                'form_params' => [
                    'target' => $target,
                    'message' => $message,
                    'countryCode' => '62'
                ]
            ]);



            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}

