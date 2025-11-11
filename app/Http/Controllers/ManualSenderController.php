<?php

namespace App\Http\Controllers;

use App\Models\Debitur;
use App\Models\PesanTemplate;
use App\Jobs\SendWhatsAppReminderManual;
use Illuminate\Http\Request;
use App\Models\Utang;
// Hapus use Illuminate\Support\Facades\Storage; karena sudah tidak dipakai

class ManualSenderController extends Controller
{
    /**
     * Menampilkan form untuk memilih Utang dan Template.
     */
    public function showManualForm()
    {
        // Hanya ambil utang yang belum lunas
        $utangs = Utang::with('debitur')
                        ->where('status', 'BELUM_LUNAS')
                        ->orderBy('tanggal_jatuh_tempo')
                        ->get();

        $templates = PesanTemplate::all();

        return view('manual.send', compact('utangs', 'templates'));
    }

    /**
     * Mengantrekan Job pengiriman pesan manual (TEKS) berdasarkan Utang.
     */
    public function sendManual(Request $request)
    {
        $validated = $request->validate([
            'utang_id' => 'required|exists:utangs,id',
            'template_id' => 'required|exists:pesan_templates,id',
        ]);

        $utang = Utang::find($validated['utang_id']);
        $template = PesanTemplate::find($validated['template_id']);

        // Kirim Job ke queue.
        SendWhatsAppReminderManual::dispatch($utang, $template);

        return redirect()->route('manual.form')->with('success', 'Pesan penagihan teks manual berhasil diantrekan untuk dikirim!');
    }

    /**
     * METHOD sendFileManual DIHAPUS SEPENUHNYA!
     */
}
