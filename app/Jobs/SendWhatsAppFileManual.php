<?php
// app/Jobs/SendWhatsAppFileManual.php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\WhatsAppService;
use App\Models\LogPenagihan;
use Illuminate\Support\Facades\Log;

class SendWhatsAppFileManual implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $phone;
    protected $fileUrl;
    protected $caption;

    public function __construct(string $phone, string $fileUrl, string $caption)
    {
        $this->phone = $phone;
        $this->fileUrl = $fileUrl;
        $this->caption = $caption;
    }

    /**
     * Eksekusi Job.
     */
    public function handle(WhatsAppService $waService)
    {
        // 1. Panggil Service untuk kirim File
        // Memanggil sendFile() dari WhatsAppService
        $apiResponse = $waService->sendFile($this->phone, $this->fileUrl, $this->caption);

        // 2. Simpan Log (utang_id diisi NULL karena ini pengiriman dokumen khusus/file)
        LogPenagihan::create([
            'utang_id' => null,
            'tanggal_kirim' => now(),
            'status_kirim' => $apiResponse['status'] === 'success' ? 'TERKIRIM (DOKUMEN)' : 'GAGAL (DOKUMEN)',
            'isi_pesan_terkirim' => "DOKUMEN: {$this->caption} (URL: {$this->fileUrl})",
            'respon_api' => json_encode($apiResponse['response_data'])
        ]);

        if ($apiResponse['status'] !== 'success') {
            Log::error("Pengiriman WA Dokumen GAGAL ke {$this->phone}.");
        }
    }
}
