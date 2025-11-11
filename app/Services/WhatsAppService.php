<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service Class untuk menangani komunikasi dengan API WhatsApp Gateway.
 */
class WhatsAppService
{
    protected $apiUrl;
    protected $apiKey;

    public function __construct()
    {
        // Ambil konfigurasi dari file .env
        $this->apiUrl = env('WA_API_URL', 'https://api-wa.example.com/send');
        $this->apiKey = env('WA_API_KEY', 'YOUR_DEFAULT_API_KEY');

        // Opsional: Cek apakah API URL sudah disetel
        if (!$this->apiUrl || $this->apiUrl === 'https://api-wa.example.com/send') {
            Log::warning("WA_API_URL belum dikonfigurasi. Menggunakan mode simulasi.");
        }
    }

    /**
     * Mengirim pesan teks ke nomor WhatsApp tertentu.
     * * @param string $recipient Nomor WA tujuan (e.g., 62812xxxx)
     * @param string $message Isi pesan yang sudah diformat
     * @return array Respon API atau data simulasi
     */
    public function sendMessage(string $recipient, string $message): array
    {
        // Jika API Key atau URL belum disetel, lakukan simulasi
        if ($this->apiKey === 'YOUR_DEFAULT_API_KEY' || empty($this->apiUrl)) {
            Log::info("SIMULASI WA: Pesan ke {$recipient} - {$message}");
            return [
                'status' => 'success',
                'message' => 'Pesan sukses dikirim (SIMULASI)',
                'http_code' => 200,
                'response_data' => ['simulated_id' => uniqid()]
            ];
        }

        try {
            // Panggilan API WA Gateway menggunakan Laravel HTTP Client
            $response = Http::timeout(10)->post($this->apiUrl, [
                'api_key' => $this->apiKey,
                'phone' => $recipient, // Sesuaikan dengan parameter API Gateway Anda
                'message' => $message,
                // Tambahkan parameter lain seperti device_id jika diperlukan oleh API Anda
            ]);

            // Cek apakah request sukses
            if ($response->successful()) {
                Log::info("WA API Success: Pesan terkirim ke {$recipient}");
                return [
                    'status' => 'success',
                    'message' => 'Pesan terkirim',
                    'http_code' => $response->status(),
                    'response_data' => $response->json() // Menyimpan JSON response dari API
                ];
            } else {
                Log::error("WA API Failure: Status {$response->status()} untuk {$recipient}. Body: {$response->body()}");
                return [
                    'status' => 'error',
                    'message' => 'Gagal terkirim, cek respons API.',
                    'http_code' => $response->status(),
                    'response_data' => $response->json() ?? ['raw_response' => $response->body()]
                ];
            }
        } catch (\Throwable $e) {
            Log::critical("WA API Exception: {$e->getMessage()}");
            return [
                'status' => 'error',
                'message' => "Exception: {$e->getMessage()}",
                'http_code' => 500,
                'response_data' => ['exception' => $e->getMessage()]
            ];
        }
    }
}
