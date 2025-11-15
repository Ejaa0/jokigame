@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-800 text-white p-8 rounded-2xl shadow-lg mt-10">
    <h1 class="text-3xl font-bold mb-6">✏️ Edit Game</h1>

    <form action="{{ route('games.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Nama Game --}}
        <div>
            <label for="nama_game" class="block mb-2 text-sm font-semibold">Nama Game</label>
            <input type="text" id="nama_game" name="nama_game" value="{{ old('nama_game', $game->nama_game) }}" required
                class="w-full px-4 py-2 rounded bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        {{-- Gambar/Icon --}}
        <div>
            <label for="icon" class="block mb-2 text-sm font-semibold">Ganti Icon</label>
            @if ($game->icon)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $game->icon) }}" alt="{{ $game->nama_game }}"
                        class="w-24 h-24 object-cover rounded-lg border border-gray-600">
                </div>
            @endif
            <input type="file" id="icon" name="icon"
                class="w-full px-4 py-2 rounded bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                accept="image/*">
            <p class="text-sm text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-between items-center pt-4">
            <a href="{{ route('games.index') }}" class="text-gray-400 hover:text-gray-200">← Kembali</a>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
