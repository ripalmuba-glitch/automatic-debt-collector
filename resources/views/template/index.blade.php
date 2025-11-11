@extends('layouts.app')

@section('title', 'Manajemen Template Pesan')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Template Pesan WhatsApp</h1>
        <a href="{{ route('template.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
            + Tambah Template Baru
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        {{-- KOREKSI BARIS INI: Mengganti teks tanpa quotes menjadi string literal dengan quotes --}}
        <div class="p-4 bg-yellow-100 text-yellow-800 text-sm border-b">
            Gunakan placeholder berikut di isi pesan: **{{'{'.'nama_debitur'.'}'}}**, **{{'{'.'jumlah_utang'.'}'}}**, **{{'{'.'tanggal_jatuh_tempo'.'}'}}**
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Template</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Isi Pesan Singkat</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($templates as $template)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $template->nama_template }}</td>
                    {{-- Str::limit perlu di-import di awal file jika tidak ada, atau gunakan \Illuminate\Support\Str::limit --}}
                    <td class="px-6 py-4 text-sm text-gray-600">{{ Illuminate\Support\Str::limit($template->isi_pesan, 80) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center space-x-2">
                        <a href="{{ route('template.edit', $template) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        <span class="text-gray-300">|</span>
                        <form action="{{ route('template.destroy', $template) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus Template ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada template pesan yang dibuat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $templates->links() }}
        </div>
    </div>
@endsection
