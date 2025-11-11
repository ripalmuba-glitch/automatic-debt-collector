<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Debitur;
use App\Models\Utang;
use App\Models\LogPenagihan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Untuk agregasi SQL

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Data Statistik Utama
        $totalDebitur = Debitur::count();
        
        $totalUtangAktif = Utang::where('status', 'BELUM_LUNAS')->sum('jumlah_utang');
        
        // Asumsi status untuk pesan yang berhasil dikirim adalah TERKIRIM atau TERKIRIM (MANUAL) / TERKIRIM (DOKUMEN)
        $pesanTerkirimHariIni = LogPenagihan::whereDate('tanggal_kirim', Carbon::today())
                                            ->where(function ($query) {
                                                $query->where('status_kirim', 'TERKIRIM')
                                                      ->orWhere('status_kirim', 'like', 'TERKIRIM%');
                                            })
                                            ->count();

        // 2. Data untuk Grafik (Contoh: Utang Jatuh Tempo dalam 7 Hari ke Depan)
        $labels = [];
        $dataUtang = [];
        
        // Loop untuk 7 hari ke depan
        for ($i = 0; $i <= 7; $i++) {
            $date = Carbon::today()->addDays($i);
            
            // Cari total utang yang jatuh tempo pada tanggal ini
            $utangJatTem = Utang::where('status', 'BELUM_LUNAS')
                                 ->whereDate('tanggal_jatuh_tempo', $date)
                                 ->sum('jumlah_utang');
            
            $labels[] = $date->format('d M'); // Label untuk grafik
            $dataUtang[] = round($utangJatTem / 1000000, 2); // Tampilkan dalam Juta (atau angka penuh)
        }

        $data = [
            'total_debitur' => $totalDebitur,
            'total_utang_aktif' => $totalUtangAktif,
            'persen_utang_aktif' => number_format(Utang::where('status', 'LUNAS')->count() > 0 ? ($totalUtangAktif / Utang::sum('jumlah_utang')) * 100 : 0, 0),
            'pesan_terkirim_hari_ini' => $pesanTerkirimHariIni,
            'chart_labels' => $labels,
            'chart_data' => $dataUtang,
        ];
        
        return view('dashboard.index', compact('data'));
    }
}