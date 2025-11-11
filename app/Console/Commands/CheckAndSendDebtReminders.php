<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Utang;
use App\Models\PesanTemplate;
use App\Jobs\SendWhatsAppReminderManual;
use App\Models\Setting; // PENTING: Import model Setting
use Carbon\Carbon;

class CheckAndSendDebtReminders extends Command
{
    /**
     * Nama dan tanda tangan konsol.
     * @var string
     */
    protected $signature = 'debt:check-reminders';

    /**
     * Deskripsi perintah konsol.
     * @var string
     */
    protected $description = 'Checks for due debts and sends WhatsApp reminders based on configured days.';

    /**
     * Jalankan perintah konsol.
     */
    public function handle()
    {
        // 1. Ambil aturan hari penagihan dari database.
        $reminderDaysString = Setting::get('DEBT_REMINDER_DAYS', '0,3,7');

        // Konversi string "0,3,7" menjadi array integer [0, 3, 7]
        // Filter untuk memastikan hanya angka yang valid (dan mengubah ke integer)
        $daysOffsets = collect(explode(',', $reminderDaysString))
                        ->map(fn($day) => (int)trim($day))
                        ->filter(fn($day) => is_numeric($day) && $day >= 0)
                        ->unique() // Hindari duplikasi hari
                        ->toArray();

        if (empty($daysOffsets)) {
            $this->info('Pengaturan hari penagihan kosong atau tidak valid. Tidak ada penagihan yang diproses.');
            return Command::SUCCESS;
        }

        $this->info("Memeriksa utang untuk offset hari: " . implode(', ', $daysOffsets));

        $defaultTemplate = PesanTemplate::where('tipe', 'TEXT')
                                      ->where('nama_template', 'like', '%standar%')
                                      ->first();

        if (!$defaultTemplate) {
             $this->error("Template pesan standar (TEXT) tidak ditemukan. Mohon buat template standar terlebih dahulu.");
             return Command::FAILURE;
        }

        $totalSent = 0;
        $today = Carbon::today();

        foreach ($daysOffsets as $dayOffset) {

            // Tanggal yang sedang dicari (jatuh tempo pada hari ini + $dayOffset)
            // Contoh: Jika $dayOffset = 3, kita mencari utang yang jatuh temponya 3 hari ke depan.
            // Atau, jika $dayOffset = 0, kita mencari utang yang jatuh tempo HARI INI.
            $targetDate = $today->copy()->addDays($dayOffset)->format('Y-m-d');

            // Cari utang yang belum lunas dan jatuh temponya sesuai targetDate
            $utangs = Utang::with('debitur')
                        ->where('status', 'BELUM_LUNAS')
                        ->whereDate('tanggal_jatuh_tempo', $targetDate)
                        ->get();

            if ($utangs->isEmpty()) {
                $this->comment("Tidak ada utang jatuh tempo pada $targetDate (Offset H+$dayOffset).");
                continue;
            }

            $this->info("Menemukan {$utangs->count()} utang jatuh tempo pada $targetDate.");

            foreach ($utangs as $utang) {
                // Dispatch Job untuk mengirim pesan.
                SendWhatsAppReminderManual::dispatch($utang, $defaultTemplate);
                $totalSent++;
            }
        }

        $this->info("Proses penjadwalan selesai. Total $totalSent pesan diantrekan.");

        return Command::SUCCESS;
    }
}
