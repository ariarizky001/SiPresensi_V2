<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WaapiService
{
    protected $fonteToken;

    public function __construct()
    {
        $this->fonteToken = env('FONNTE_TOKEN', 'WP2hJ8zkgXXzkEacHcSd');
    }

    public function sendMessage($to, $message)
    {
        // Format nomor telepon jika belum diformat
        $to = $this->formatNumber($to);
        
        try {
            Log::info("Mengirim pesan WhatsApp via Fonnte ke nomor: {$to}");
            
            $response = Http::withHeaders([
                'Authorization' => $this->fonteToken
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
                Log::error('Fonnte API error: ' . $response->body());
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
}
