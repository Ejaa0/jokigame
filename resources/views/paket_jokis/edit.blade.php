@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold text-white mb-6">Edit Paket Joki - {{ $game->nama_game }}</h1>

    <form action="{{ route('paket_jokis.update', $paket->id) }}" method="POST" 
          class="bg-gray-900 p-6 rounded-xl border border-gray-700"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Nama Paket</label>
            <input type="text" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
            @error('nama_paket')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Harga (Rp)</label>
            <input type="number" name="harga" step="1000" value="{{ old('harga', $paket->harga) }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
            @error('harga')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tampilkan gambar lama --}}
        @if($paket->gambar)
        <div class="mb-4">
            <p class="text-gray-300 mb-2">Gambar Saat Ini:</p>
            <img src="{{ asset('storage/' . $paket->gambar) }}" class="w-full h-40 object-cover rounded-lg mb-3 border border-gray-600">
        </div>
        @endif

        <div class="mb-6">
            <label class="block text-gray-300 mb-2">Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" accept="image/*"
                   class="w-full text-gray-200 bg-gray-800 p-2 rounded-lg border border-gray-600">
            @error('gambar')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-between">
            <a href="{{ route('games.show', $game->id) }}" class="text-gray-400 hover:text-gray-200">← Kembali</a>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-5 py-2 rounded-lg">
                Perbarui Paket
            </button>
        </div>
    </form>
</div>
@endsection
