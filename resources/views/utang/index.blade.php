@extends('layouts.app')

@section('title', 'Manajemen Utang')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Daftar Utang</h1>
        <a href="{{ route('utang.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
            + Tambah Utang Baru
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Debitur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Utang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($utangs as $utang)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $utang->debitur->nama }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($utang->jumlah_utang, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $utang->tanggal_jatuh_tempo->format('d F Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $utang->status == 'LUNAS' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ str_replace('_', ' ', $utang->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center space-x-2">
                        @if ($utang->status == 'BELUM_LUNAS')
                            <form action="{{ route('utang.mark_paid', $utang) }}" method="POST" class="inline" onsubmit="return confirm('Tandai utang ini sebagai LUNAS?');">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900">Lunas</button>
                            </form>
                            <span class="text-gray-300">|</span>
                        @endif
                        <a href="{{ route('utang.edit', $utang) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        <span class="text-gray-300">|</span>
                        <form action="{{ route('utang.destroy', $utang) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data Utang ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data utang yang tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $utangs->links() }}
        </div>
    </div>
@endsection
