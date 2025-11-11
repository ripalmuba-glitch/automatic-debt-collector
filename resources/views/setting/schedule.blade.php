@extends('layouts.app')

@section('title', 'Pengaturan Jadwal')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8 max-w-2xl mx-auto" style="font-family: 'Inter', sans-serif;">Pengaturan Jadwal Otomatisasi</h1>

    <div class="bg-white shadow-xl rounded-xl p-6 max-w-2xl mx-auto">

        <p class="text-gray-600 mb-6 border-l-4 border-indigo-400 pl-3" style="font-family: 'Inter', sans-serif;">
            Atur waktu harian sistem akan memeriksa utang dan hari penagihan yang akan dikirim.
        </p>

        <form action="{{ route('setting.schedule.update') }}" method="POST" class="space-y-6">
            @csrf

            <h2 class="text-xl font-semibold border-b pb-2 text-indigo-600" style="font-family: 'Inter', sans-serif;">Waktu Pengiriman Harian (2x)</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="wa_time_morning" class="block text-sm font-medium text-gray-700" style="font-family: 'Inter', sans-serif;">Waktu Pagi (H:i)</label>
                    <input type="time" name="wa_time_morning" id="wa_time_morning"
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 font-medium"
                        value="{{ old('wa_time_morning', $settings['wa_time_morning']) }}" required>
                    @error('wa_time_morning') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="wa_time_evening" class="block text-sm font-medium text-gray-700" style="font-family: 'Inter', sans-serif;">Waktu Malam (H:i)</label>
                    <input type="time" name="wa_time_evening" id="wa_time_evening"
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 font-medium"
                        value="{{ old('wa_time_evening', $settings['wa_time_evening']) }}" required>
                    @error('wa_time_evening') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <h2 class="text-xl font-semibold border-b pb-2 pt-4 text-indigo-600" style="font-family: 'Inter', sans-serif;">Aturan Penagihan (Hari Jatuh Tempo)</h2>

            <div>
                <label for="debt_reminder_days" class="block text-sm font-medium text-gray-700" style="font-family: 'Inter', sans-serif;">Offset Hari Penagihan (Dipisahkan koma)</label>
                <input type="text" name="debt_reminder_days" id="debt_reminder_days"
                    placeholder="Contoh: 0,3,7 (Untuk Hari-H, H-3, H-7)"
                    class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 font-medium"
                    value="{{ old('debt_reminder_days', $settings['debt_reminder_days']) }}" required>
                <p class="text-xs text-gray-500 mt-1" style="font-family: 'Inter', sans-serif;">Gunakan '0' untuk Hari-H (tanggal jatuh tempo), '3' untuk 3 hari sebelum, dst. Pisahkan dengan koma.</p>
                @error('debt_reminder_days') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200" style="font-family: 'Inter', sans-serif;">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection
