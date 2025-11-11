<?php

namespace App\Jobs;

use App\Models\Utang;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\PesanTemplate;
use App\Models\LogPenagihan;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService; // Import Service yang baru

class SendWhatsAppReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $utang;

    public function __construct(Utang $utang)
    {
        // Load relasi debitur agar bisa digunakan di Job
        $this->utang = $utang->load('debitur');
    }

    /**
     * Eksekusi Job (Logika pengiriman API WA)
     */
    public function handle(WhatsAppService $waService) // Dependency Injection Service
    {
        // 1. Ambil Template Pesan
        // Anda bisa membuat logika yang lebih kompleks, tapi kita asumsikan template default:
        $template = PesanTemplate::where('nama_template', 'Pengingat_Standar')->first();

        // Jika template tidak ada, log error dan hentikan
        if (!$template) {
            Log::error("Template 'Pengingat_Standar' tidak ditemukan. Gagal kirim utang ID: {$this->utang->id}");
            return;
        }

        $debitur = $this->utang->debitur;

        // 2. Isi Placeholder dalam Template
        $pesan = str_replace(
            ['{{nama_debitur}}', '{{jumlah_utang}}', '{{tanggal_jatuh_tempo}}'],
            [$debitur->nama, number_format($this->utang->jumlah_utang, 0, ',', '.'), $this->utang->tanggal_jatuh_tempo->format('d M Y')],
            $template->isi_pesan
        );

        $nomor_wa = $debitur->nomor_wa;

        // 3. PANGGIL API WHATSAPP menggunakan Service
        $apiResponse = $waService->sendMessage($nomor_wa, $pesan); // Panggilan ke Service Class

        // 4. Simpan Log Penagihan
        LogPenagihan::create([
            'utang_id' => $this->utang->id,
            'tanggal_kirim' => now(),
            'status_kirim' => $apiResponse['status'] === 'success' ? 'TERKIRIM' : 'GAGAL',
            'isi_pesan_terkirim' => $pesan,
            // Simpan respons API dalam format JSON
            'respon_api' => json_encode($apiResponse['response_data'])
        ]);

        if ($apiResponse['status'] !== 'success') {
            // Jika gagal, Job bisa dilempar kembali ke queue (release) atau dicatat
            Log::error("Pengiriman WA GAGAL untuk {$nomor_wa}. Utang ID: {$this->utang->id}");
        }
    }
}
