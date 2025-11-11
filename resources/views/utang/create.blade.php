@extends('layouts.app')

@section('title', 'Tambah Utang')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Tambah Utang Baru</h1>

    <div class="bg-white p-6 shadow-lg rounded-lg max-w-lg">
        <form action="{{ route('utang.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="debitur_id" class="block text-sm font-medium text-gray-700">Pilih Debitur</label>
                <select name="debitur_id" id="debitur_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                    <option value="">-- Pilih Debitur --</option>
                    @foreach ($debiturs as $debitur)
                        <option value="{{ $debitur->id }}" {{ old('debitur_id') == $debitur->id ? 'selected' : '' }}>
                            {{ $debitur->nama }} (WA: {{ $debitur->nomor_wa }})
                        </option>
                    @endforeach
                </select>
                @error('debitur_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="jumlah_utang" class="block text-sm font-medium text-gray-700">Jumlah Utang (Rupiah)</label>
                <input type="number" name="jumlah_utang" id="jumlah_utang" min="1000" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" value="{{ old('jumlah_utang') }}" required>
                @error('jumlah_utang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="tanggal_jatuh_tempo" class="block text-sm font-medium text-gray-700">Tanggal Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" value="{{ old('tanggal_jatuh_tempo') }}" required>
                @error('tanggal_jatuh_tempo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <a href="{{ route('utang.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg mr-2">Batal</a>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg">Simpan Utang</button>
            </div>
        </form>
    </div>
@endsection
