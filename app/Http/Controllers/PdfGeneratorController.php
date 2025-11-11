<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utang;
use App\Models\PesanTemplate;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Jobs\SendWhatsAppFileManual;

class PdfGeneratorController extends Controller
{
    /**
     * Menghasilkan dan mengirim Surat Penagihan PDF.
     * Dipanggil dari form manual sender untuk membuat dan mengirim dokumen.
     */
    public function generateAndSendPdf(Request $request)
    {
        $validated = $request->validate([
            'utang_id' => 'required|exists:utangs,id',
            'template_id' => 'required|exists:pesan_templates,id',
            'target_phone' => 'required|string|max:15',
        ]);

        $utang = Utang::find($validated['utang_id']);
        $template = PesanTemplate::find($validated['template_id']);

        if ($template->tipe !== 'PDF') {
            return back()->with('error', 'Template yang dipilih bukan bertipe Surat/PDF.')->withInput();
        }

        // 1. GENERATE PDF DARI BLADE
        $data = [
            'utang' => $utang,
            // Konten surat diambil dari isi_pesan (yang sekarang berisi HTML/Teks surat)
            'template_isi' => $template->isi_pesan,
            'tanggal_surat' => now(),
            // Tambahkan data custom Admin (Logo, TTD) jika diperlukan
        ];

        $pdf = Pdf::loadView('pdf.surat_penagihan_draft', $data);

        // 2. Simpan PDF ke storage/public
        // Pastikan Anda sudah menjalankan 'php artisan storage:link'
        $filename = 'surat_penagihan_' . $utang->id . '_' . time() . '.pdf';
        Storage::disk('public')->put('surat_penagihan/' . $filename, $pdf->output());

        // 3. Dapatkan URL publik
        $fileUrl = Storage::url('surat_penagihan/' . $filename);

        // 4. Kirim ke Queue Worker
        SendWhatsAppFileManual::dispatch($validated['target_phone'], $fileUrl, 'Surat Peringatan Penagihan Utang: ' . $utang->debitur->nama);

        return back()->with('success', 'Surat penagihan PDF berhasil dibuat dan diantrekan untuk dikirim ke WA!');
    }
}
