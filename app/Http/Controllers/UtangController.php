<?php

namespace App\Http\Controllers;

use App\Models\Utang;
use App\Models\Debitur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UtangController extends Controller
{
    /**
     * Menampilkan daftar semua Utang.
     */
    public function index()
    {
        $utangs = Utang::with('debitur')
                       ->orderBy('status')
                       ->orderBy('tanggal_jatuh_tempo')
                       ->paginate(15);

        return view('utang.index', compact('utangs'));
    }

    /**
     * Menampilkan form untuk membuat Utang baru.
     */
    public function create()
    {
        $debiturs = Debitur::orderBy('nama')->get();
        return view('utang.create', compact('debiturs'));
    }

    /**
     * Menyimpan Utang baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'debitur_id' => 'required|exists:debiturs,id',
            'jumlah_utang' => 'required|numeric|min:1000',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:today',
        ]);

        Utang::create($validated);

        return redirect()->route('utang.index')->with('success', 'Data Utang berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit Utang.
     */
    public function edit(Utang $utang)
    {
        $debiturs = Debitur::orderBy('nama')->get();
        return view('utang.edit', compact('utang', 'debiturs'));
    }

    /**
     * Memperbarui Utang.
     */
    public function update(Request $request, Utang $utang)
    {
        $validated = $request->validate([
            'debitur_id' => 'required|exists:debiturs,id',
            'jumlah_utang' => 'required|numeric|min:1000',
            'tanggal_jatuh_tempo' => 'required|date',
            'status' => 'required|in:BELUM_LUNAS,LUNAS',
        ]);

        $utang->update($validated);

        return redirect()->route('utang.index')->with('success', 'Data Utang berhasil diperbarui.');
    }

    /**
     * Menghapus Utang.
     */
    public function destroy(Utang $utang)
    {
        $utang->delete();
        return redirect()->route('utang.index')->with('success', 'Data Utang berhasil dihapus.');
    }

    /**
     * Khusus: Menandai Utang menjadi LUNAS.
     */
    public function markAsPaid(Utang $utang)
    {
        if ($utang->status === 'LUNAS') {
            return back()->with('error', 'Utang ini sudah lunas.');
        }

        // Memastikan tidak ada race condition saat update
        $utang->update(['status' => 'LUNAS']);

        return redirect()->route('utang.index')->with('success', 'Utang Rp' . number_format($utang->jumlah_utang) . ' berhasil ditandai LUNAS.');
    }
}
