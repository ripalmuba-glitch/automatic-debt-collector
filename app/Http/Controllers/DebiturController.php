<?php

namespace App\Http\Controllers;

use App\Models\Debitur;
use Illuminate\Http\Request;

class DebiturController extends Controller
{
    /**
     * Menampilkan daftar semua Debitur.
     */
    public function index()
    {
        $debiturs = Debitur::orderBy('nama')->paginate(10);
        return view('debitur.index', compact('debiturs'));
    }

    /**
     * Menampilkan form untuk membuat Debitur baru.
     */
    public function create()
    {
        return view('debitur.create');
    }

    /**
     * Menyimpan Debitur baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            // Format WA: 62812xxxxxx
            'nomor_wa' => 'required|string|max:15|unique:debiturs,nomor_wa',
            'email' => 'nullable|email|max:255',
        ]);

        Debitur::create($validated);

        return redirect()->route('debitur.index')->with('success', 'Debitur berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit Debitur.
     */
    public function edit(Debitur $debitur)
    {
        return view('debitur.edit', compact('debitur'));
    }

    /**
     * Memperbarui Debitur di database.
     */
    public function update(Request $request, Debitur $debitur)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            // Pastikan nomor WA unik, kecuali untuk dirinya sendiri
            'nomor_wa' => 'required|string|max:15|unique:debiturs,nomor_wa,' . $debitur->id,
            'email' => 'nullable|email|max:255',
        ]);

        $debitur->update($validated);

        return redirect()->route('debitur.index')->with('success', 'Data Debitur berhasil diperbarui.');
    }

    /**
     * Menghapus Debitur dari database.
     */
    public function destroy(Debitur $debitur)
    {
        // Semua data utang terkait juga akan terhapus karena onDelete('cascade')
        $debitur->delete();

        return redirect()->route('debitur.index')->with('success', 'Debitur berhasil dihapus.');
    }
}
