<?php

namespace App\Jobs;

use App\Models\Utang;
use App\Models\PesanTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\WhatsAppService;
use App\Models\LogPenagihan;
use Illuminate\Support\Facades\Log;

class SendWhatsAppReminderManual implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $utang;
    protected $template;

    public function __construct(Utang $utang, PesanTemplate $template)
    {
        $this->utang = $utang->load('debitur');
        $this->template = $template;
    }

    public function handle(WhatsAppService $waService)
    {
        $debitur = $this->utang->debitur;

        // 1. Isi Placeholder menggunakan template yang dipilih Admin
        $pesan = str_replace(
            ['{{nama_debitur}}', '{{jumlah_utang}}', '{{tanggal_jatuh_tempo}}'],
            [$debitur->nama, number_format($this->utang->jumlah_utang, 0, ',', '.'), $this->utang->tanggal_jatuh_tempo->format('d M Y')],
            $this->template->isi_pesan
        );

        $nomor_wa = $debitur->nomor_wa;

        // 2. Panggil API WhatsApp
        $apiResponse = $waService->sendMessage($nomor_wa, $pesan);

        // 3. Simpan Log Penagihan (Dicatat sebagai 'MANUAL')
        LogPenagihan::create([
            'utang_id' => $this->utang->id,
            'tanggal_kirim' => now(),
            // Tambahkan tag atau keterangan di pesan untuk membedakan dengan pengiriman otomatis
            'status_kirim' => $apiResponse['status'] === 'success' ? 'TERKIRIM (MANUAL)' : 'GAGAL (MANUAL)',
            'isi_pesan_terkirim' => $pesan,
            'respon_api' => json_encode($apiResponse['response_data'])
        ]);

        if ($apiResponse['status'] !== 'success') {
            Log::error("Pengiriman WA Manual GAGAL untuk {$nomor_wa}. Utang ID: {$this->utang->id}");
        }
    }
}
