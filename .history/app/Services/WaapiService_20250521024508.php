<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
        // Format nomor telepon jika belum diformat
        $to = $this->formatNumber($to);

        try {
            // Log konfigurasi untuk debugging
            Log::info("WaapiService config - Token: " . (empty($this->apiToken) ? "KOSONG" : "TERISI") .
                      ", Instance ID: " . (empty($this->instanceId) ? "KOSONG" : $this->instanceId));

            // Coba gunakan format URL alternatif
            $baseUrl = "https://api.waapi.app/api/v1/instances/{$this->instanceId}/send/text";

            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->post($baseUrl, [
                    'to' => $to,
                    'message' => $message
                ]);

                Log::info('WaapiService response: ' . json_encode($response->json()));

                return [
                    'success' => $response->successful(),
                    'data' => $response->json(),
                    'status_code' => $response->status()
                ];
            } catch (\Exception $innerException) {
                Log::warning("WaapiService gagal, mencoba Fonnte: " . $innerException->getMessage());
                // Jika gagal, coba gunakan Fonnte API sebagai fallback
                return $this->sendMessageViaFonnte($to, $message);
            }

        } catch (\Exception $e) {
            Log::error('WaapiService error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    private function formatNumber($number)
    {
        // Hapus semua karakter non-digit
        $number = preg_replace('/[^0-9]/', '', $number);

        // Jika dimulai dengan '0', ganti dengan kode negara Indonesia '62'
        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }

        // Jika belum ada kode negara, tambahkan
        if (substr($number, 0, 2) !== '62') {
            $number = '62' . $number;
        }

        return $number;
    }

    // Metode alternatif menggunakan Fonnte
    private function sendMessageViaFonnte($to, $message)
    {
        try {
            $fonteToken = env('FONNTE_TOKEN', 'WP2hJ8zkgXXzkEacHcSd'); // Ambil dari environment

            if (empty($fonteToken)) {
                Log::error('FONNTE_TOKEN tidak dikonfigurasi di .env');
                return [
                    'success' => false,
                    'error' => 'FONNTE_TOKEN tidak dikonfigurasi'
                ];
            }

            $response = Http::withHeaders([
                'Authorization' => $fonteToken
            ])->post('https://api.fonnte.com/send', [
                'target' => $to,
                'message' => $message,
                'countryCode' => '62',
            ]);

            Log::info('Fonnte response: ' . json_encode($response->json()));

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status_code' => $response->status(),
                    'provider' => 'fonnte'
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Fonnte API error: ' . $response->body(),
                    'provider' => 'fonnte'
                ];
            }

        } catch (\Exception $e) {
            Log::error('Fonnte API error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Fonnte error: ' . $e->getMessage(),
                'provider' => 'fonnte'
            ];
        }
    }
}
