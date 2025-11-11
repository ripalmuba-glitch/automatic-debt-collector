@extends('layouts.app')

@section('title', 'Kirim Pesan Manual')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8 max-w-2xl mx-auto">Kirim Pesan Penagihan Manual</h1>

    <div class="bg-white shadow-xl rounded-xl p-6 max-w-2xl mx-auto">

        <h2 class="text-xl font-semibold text-gray-700 mb-6 border-b pb-2">Pesan Teks</h2>

        <div class="max-w-full">
            <p class="text-sm text-gray-600 mb-6 border-l-4 border-orange-400 pl-3">
                Pilih utang debitur dan template pesan. Sistem akan otomatis mengisi *placeholder* sebelum pesan diantrekan.
            </p>

            <form action="{{ route('manual.send') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="utang_id" class="block text-sm font-medium text-gray-700">Pilih Debitur & Utang</label>
                    <select name="utang_id" id="utang_id" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-orange-500 focus:border-orange-500 font-medium" required>
                        <option value="">-- Pilih Utang yang Belum Lunas --</option>
                        @foreach ($utangs as $utang)
                            <option value="{{ $utang->id }}" {{ old('utang_id') == $utang->id ? 'selected' : '' }}>
                                {{ $utang->debitur->nama }} (Utang: Rp{{ number_format($utang->jumlah_utang, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('utang_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="template_id" class="block text-sm font-medium text-gray-700">Pilih Template Pesan</label>
                    <select name="template_id" id="template_id" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-orange-500 focus:border-orange-500 font-medium" required>
                        <option value="">-- Pilih Template --</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>
                                [{{ $template->tipe }}] {{ $template->nama_template }}
                            </option>
                        @endforeach
                    </select>
                    @error('template_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-6 flex justify-center">
                    <button type="submit" class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200">
                        Antrekan Kirim Teks
                    </button>

                    </div>
            </form>
        </div>
    </div>

    <div class="mt-4 p-4 bg-yellow-50 rounded-xl text-sm text-yellow-800 border border-yellow-200 shadow-sm mx-auto max-w-2xl">
        **Penting:** Selalu pastikan Queue Worker sedang berjalan (`php artisan queue:work`) agar semua pengiriman segera dieksekusi.
    </div>
@endsection
