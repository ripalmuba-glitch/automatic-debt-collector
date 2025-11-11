<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class ScheduleSettingController extends Controller
{
    /**
     * Menampilkan form pengaturan.
     */
    public function index()
    {
        // Baris-baris ini akan berhasil dijalankan setelah tabel settings ada
        $settings = [
            'wa_time_morning' => Setting::get('WA_TIME_MORNING', '07:00'),
            'wa_time_evening' => Setting::get('WA_TIME_EVENING', '19:00'),
            'debt_reminder_days' => Setting::get('DEBT_REMINDER_DAYS', '0,3,7'),
        ];

        return view('setting.schedule', compact('settings'));
    }

    /**
     * Menyimpan pengaturan jadwal dan aturan.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'wa_time_morning' => 'required|date_format:H:i',
            'wa_time_evening' => 'required|date_format:H:i|after:wa_time_morning',
            'debt_reminder_days' => 'required|regex:/^[\d,]+$/',
        ]);

        Setting::set('WA_TIME_MORNING', $validated['wa_time_morning']);
        Setting::set('WA_TIME_EVENING', $validated['wa_time_evening']);
        Setting::set('DEBT_REMINDER_DAYS', $validated['debt_reminder_days']);

        return back()->with('success', 'Pengaturan jadwal berhasil disimpan! Harap restart Queue Worker dan Web Server jika ada perubahan signifikan.');
    }
}
