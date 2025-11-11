<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Setting; // PENTING: Import model Setting

class Kernel extends ConsoleKernel
{
    /**
     * Tentukan perintah jadwal aplikasi.
     */
    protected function schedule(Schedule $schedule): void
    {
        // 1. Ambil waktu pengiriman dari database. Gunakan default jika belum ada.
        $timeMorning = Setting::get('WA_TIME_MORNING', '07:00');
        $timeEvening = Setting::get('WA_TIME_EVENING', '19:00');

        // 2. Jadwalkan perintah untuk berjalan di waktu yang ditentukan.
        // Perintah ini akan mengecek dan mengirimkan pesan penagihan sesuai aturan.

        $schedule->command('debt:check-reminders')
                 ->dailyAt($timeMorning)
                 ->onOneServer() // Pastikan hanya berjalan di satu server jika menggunakan multi-server
                 ->withoutOverlapping();

        $schedule->command('debt:check-reminders')
                 ->dailyAt($timeEvening)
                 ->onOneServer()
                 ->withoutOverlapping();
    }

    /**
     * Daftarkan perintah untuk aplikasi.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
