@extends('layouts.app')

@section('title', 'Log Penagihan')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Log Penagihan WhatsApp</h1>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kirim</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Debitur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jml. Utang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Kirim</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($logs as $log)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $log->tanggal_kirim->format('d M Y H:i:s') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $log->utang->debitur->nama ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($log->utang->jumlah_utang ?? 0, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $log->status_kirim == 'TERKIRIM' ? 'bg-green-100 text-green-800' : ($log->status_kirim == 'GAGAL' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ $log->status_kirim }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <a href="{{ route('log.show', $log) }}" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada riwayat pengiriman pesan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $logs->links() }}
        </div>
    </div>
@endsection
