@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')

    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mb-2">SELAMAT DATANG ADMINISTRATOR 👋</h1>
        <p class="text-gray-500">Ini adalah ringkasan performa sistem penagihan utang Anda.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-orange-500 transform transition duration-300 hover:scale-[1.02]">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Debitur</h3>
            <div class="flex items-center justify-between">
                <p class="text-4xl font-bold text-gray-900">{{ number_format($data['total_debitur']) }} Orang</p>
                <svg class="w-10 h-10 text-orange-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-5a2 2 0 00-2-2h-3V5a2 2 0 00-2-2H9a2 2 0 00-2 2v3H4a2 2 0 00-2 2v5h5"></path></svg>
            </div>
            <p class="text-xs text-gray-400 mt-2">Data ini mencakup semua kontak</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500 transform transition duration-300 hover:scale-[1.02]">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Utang Aktif</h3>
            <div class="flex items-center justify-between">
                <p class="text-4xl font-bold text-red-600">Rp {{ number_format($data['total_utang_aktif'], 0, ',', '.') }}</p>
                 <svg class="w-10 h-10 text-red-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3 .895 3 2s-1.343 2-3 2-3 .895-3 2c0 1.105 1.343 2 3 2m0-8V6m0 10v-2"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19c-4.418 0-8-1.79-8-4s3.582-4 8-4 8 1.79 8 4-3.582 4-8 4z"></path></svg>
            </div>
            <p class="text-xs text-gray-400 mt-2">Belum Lunas: {{ $data['persen_utang_aktif'] }}% dari total</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500 transform transition duration-300 hover:scale-[1.02]">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Pesan Terkirim Hari Ini</h3>
            <div class="flex items-center justify-between">
                <p class="text-4xl font-bold text-green-600">{{ number_format($data['pesan_terkirim_hari_ini']) }} Pesan</p>
                <svg class="w-10 h-10 text-green-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <p class="text-xs text-gray-400 mt-2">Pengiriman otomatis yang sukses</p>
        </div>
    </div>

    <div class="mt-8 bg-white p-6 rounded-xl shadow-lg border border-gray-200">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Grafik Jatuh Tempo Mendatang</h3>
        <p class="text-gray-500 mb-4">Visualisasi Utang yang akan jatuh tempo dalam 7 hari ke depan (Dalam Juta Rupiah).</p>

        <div class="h-80">
            <canvas id="debtChart"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('debtChart');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($data['chart_labels']), // Ambil label dari Controller
                    datasets: [{
                        label: 'Utang Jatuh Tempo (Juta Rp)',
                        data: @json($data['chart_data']), // Ambil data dari Controller
                        backgroundColor: 'rgba(255, 99, 132, 0.7)', // Merah/Orange
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah Utang (Juta Rp)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true
                        }
                    }
                }
            });
        });
    </script>
@endsection
