@extends('layouts.app')

@section('title', 'Edit Template')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Template: {{ $template->nama_template }}</h1>

    <div class="bg-white p-6 shadow-lg rounded-lg max-w-2xl">
        <div class="mb-4 p-4 bg-yellow-100 text-yellow-800 text-sm rounded-lg">
            **Placeholder yang tersedia:** `{{'{'.'nama_debitur'.'}'}}`, `{{'{'.'jumlah_utang'.'}'}}`, `{{'{'.'tanggal_jatuh_tempo'.'}'}}`.
        </div>

        <form action="{{ route('template.update', $template) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="tipe" class="block text-sm font-medium text-gray-700">Tipe Template</label>
                <select name="tipe" id="tipe" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                    <option value="TEXT" {{ old('tipe', $template->tipe) == 'TEXT' ? 'selected' : '' }}>Pesan Teks (WhatsApp Chat)</option>
                    <option value="PDF" {{ old('tipe', $template->tipe) == 'PDF' ? 'selected' : '' }}>Surat Penagihan (HTML/PDF)</option>
                </select>
                @error('tipe') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="nama_template" class="block text-sm font-medium text-gray-700">Nama Template</label>
                <input type="text" name="nama_template" id="nama_template" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" value="{{ old('nama_template', $template->nama_template) }}" required>
                @error('nama_template') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="isi_pesan" class="block text-sm font-medium text-gray-700">
                    Isi Pesan / Konten Surat (Gunakan format HTML sederhana jika tipe PDF)
                </label>
                <textarea name="isi_pesan" id="isi_pesan" rows="6" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>{{ old('isi_pesan', $template->isi_pesan) }}</textarea>
                @error('isi_pesan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <a href="{{ route('template.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg mr-2">Batal</a>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg">Update Template</button>
            </div>
        </form>
    </div>
@endsection
