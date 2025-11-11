<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebiturController;
use App\Http\Controllers\UtangController;
use App\Http\Controllers\PesanTemplateController;
use App\Http\Controllers\LogPenagihanController;
use App\Http\Controllers\ManualSenderController;
use App\Http\Controllers\ScheduleSettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- LOGIN & LOGOUT ---

// 1. GET: Menampilkan form login (URL: /)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');

// 2. POST: Memproses login. (Koreksi untuk mengatasi Error 405)
// Kita menggunakan POST ke / sebagai solusi darurat caching, namun Route::post('/login') juga valid.
Route::post('/', [AuthController::class, 'login'])->name('login.post');

// POST: Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');

// --- AREA ADMIN (Membutuhkan Auth) ---
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Data Master
    Route::resource('debitur', DebiturController::class);
    Route::resource('utang', UtangController::class);
    Route::post('utang/{utang}/paid', [UtangController::class, 'markAsPaid'])->name('utang.mark_paid');

    // CRUD Template Pesan
    Route::resource('template', PesanTemplateController::class);

    // LOG & LAPORAN
    Route::get('log-penagihan', [LogPenagihanController::class, 'index'])->name('log.index');
    Route::get('log-penagihan/{logPenagihan}', [LogPenagihanController::class, 'show'])->name('log.show');

    // PENGATURAN JADWAL
    Route::get('schedule-setting', [ScheduleSettingController::class, 'index'])->name('setting.schedule.index');
    Route::post('schedule-setting', [ScheduleSettingController::class, 'update'])->name('setting.schedule.update');

    // KIRIM MANUAL (Hanya Teks)
    Route::get('manual-sender', [ManualSenderController::class, 'showManualForm'])->name('manual.form');
    Route::post('manual-sender', [ManualSenderController::class, 'sendManual'])->name('manual.send');

    // CATATAN: Route untuk sendFileManual dan generate.send.pdf telah dihapus.
});
