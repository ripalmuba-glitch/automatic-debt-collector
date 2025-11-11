@extends('layouts.app')

@section('title', 'Detail Log')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Detail Log Pengiriman</h1>
        <a href="{{ route('log.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
            &larr; Kembali ke Log
        </a>
    </div>

    <div class="bg-white p-6 shadow-lg rounded-lg">
        <h2 class="text-2xl font-semibold mb-4 border-b pb-2 text-orange-600">Info Pengiriman</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-4 text-gray-700">
            <div>
                <p class="font-medium text-sm text-gray-500">Waktu Kirim</p>
                <p class="text-lg">{{ $logPenagihan->tanggal_kirim->format('d F Y H:i:s') }}</p>
            </div>
            <div>
                <p class="font-medium text-sm text-gray-500">Status</p>
                <p class="text-lg">
                    <span class="px-2 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                        {{ $logPenagihan->status_kirim == 'TERKIRIM' ? 'bg-green-100 text-green-800' : ($logPenagihan->status_kirim == 'GAGAL' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ $logPenagihan->status_kirim }}
                    </span>
                </p>
            </div>
            <div class="md:col-span-2">
                <p class="font-medium text-sm text-gray-500">Penerima (Debitur)</p>
                <p class="text-lg">{{ $logPenagihan->utang->debitur->nama ?? 'Data Debitur Terhapus' }} ({{ $logPenagihan->utang->debitur->nomor_wa ?? 'N/A' }})</p>
            </div>
        </div>

        <h2 class="text-2xl font-semibold mt-8 mb-4 border-b pb-2 text-orange-600">Pesan dan Respons</h2>

        <div class="space-y-6">
            <div>
                <p class="font-medium text-sm text-gray-500">Isi Pesan Terkirim</p>
                <pre class="bg-gray-50 p-4 rounded-lg whitespace-pre-wrap text-sm border">{{ $logPenagihan->isi_pesan_terkirim }}</pre>
            </div>
            <div>
                <p class="font-medium text-sm text-gray-500">Respons API Gateway</p>
                <pre class="bg-gray-50 p-4 rounded-lg whitespace-pre-wrap text-sm border text-red-700">
@if ($responseData)
{{ json_encode($responseData, JSON_PRETTY_PRINT) }}
@else
{{ $logPenagihan->respon_api ?? 'Tidak ada respons yang tercatat.' }}
@endif
                </pre>
                <p class="text-xs text-gray-500 mt-1">Respons ini membantu melacak kegagalan dari penyedia API WhatsApp.</p>
            </div>
        </div>
    </div>
@endsection
