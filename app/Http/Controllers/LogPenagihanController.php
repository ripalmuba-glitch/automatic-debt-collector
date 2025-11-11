<?php

namespace App\Http\Controllers;

use App\Models\LogPenagihan;
use Illuminate\Http\Request;

class LogPenagihanController extends Controller
{
    /**
     * Menampilkan daftar semua Log Penagihan.
     */
    public function index()
    {
        // Ambil log terbaru, dengan memuat relasi utang dan debitur untuk detail
        $logs = LogPenagihan::with('utang.debitur')
                            ->orderBy('tanggal_kirim', 'desc')
                            ->paginate(20);

        return view('log.index', compact('logs'));
    }

    /**
     * Menampilkan detail spesifik dari Log Penagihan.
     */
    public function show(LogPenagihan $logPenagihan)
    {
        // Muat relasi sebelum ditampilkan
        $logPenagihan->load('utang.debitur');

        // Coba decode JSON respons API agar bisa ditampilkan dengan rapi
        $responseData = json_decode($logPenagihan->respon_api, true);

        return view('log.show', compact('logPenagihan', 'responseData'));
    }
}
