@extends('layouts.app')

@section('title', 'Edit Debitur')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Debitur: {{ $debitur->nama }}</h1>

    <div class="bg-white p-6 shadow-lg rounded-lg max-w-lg">
        <form action="{{ route('debitur.update', $debitur) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" value="{{ old('nama', $debitur->nama) }}" required>
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="nomor_wa" class="block text-sm font-medium text-gray-700">Nomor WhatsApp (e.g., 62812xxxx)</label>
                <input type="text" name="nomor_wa" id="nomor_wa" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" value="{{ old('nomor_wa', $debitur->nomor_wa) }}" required>
                @error('nomor_wa') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700">Email (Opsional)</label>
                <input type="email" name="email" id="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" value="{{ old('email', $debitur->email) }}">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <a href="{{ route('debitur.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg mr-2">Batal</a>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg">Update Debitur</button>
            </div>
        </form>
    </div>
@endsection
