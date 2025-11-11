<?php

namespace App\Http\Controllers;

use App\Models\PesanTemplate;
use Illuminate\Http\Request;

class PesanTemplateController extends Controller
{
    /**
     * Menampilkan daftar semua Template.
     */
    public function index()
    {
        $templates = PesanTemplate::orderBy('nama_template')->paginate(10);
        return view('template.index', compact('templates'));
    }

    /**
     * Menampilkan form untuk membuat Template baru.
     */
    public function create()
    {
        return view('template.create');
    }

    /**
     * Menyimpan Template baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_template' => 'required|string|max:50|unique:pesan_templates,nama_template',
            'isi_pesan' => 'required|string',
            'tipe' => 'required|in:TEXT,PDF', // Validasi 'tipe'
        ]);

        // Baris 38: PesanTemplate::create($validated);
        PesanTemplate::create($validated);

        return redirect()->route('template.index')->with('success', 'Template pesan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit Template.
     */
    public function edit(PesanTemplate $template)
    {
        return view('template.edit', compact('template'));
    }

    /**
     * Memperbarui Template.
     */
    public function update(Request $request, PesanTemplate $template)
    {
        $validated = $request->validate([
            'nama_template' => 'required|string|max:50|unique:pesan_templates,nama_template,' . $template->id,
            'isi_pesan' => 'required|string',
            'tipe' => 'required|in:TEXT,PDF', // Validasi 'tipe'
        ]);

        $template->update($validated);

        return redirect()->route('template.index')->with('success', 'Template pesan berhasil diperbarui.');
    }

    /**
     * Menghapus Template.
     */
    public function destroy(PesanTemplate $template)
    {
        $template->delete();
        return redirect()->route('template.index')->with('success', 'Template pesan berhasil dihapus.');
    }
}
