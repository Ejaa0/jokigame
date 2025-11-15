@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-800 text-white p-8 rounded-2xl shadow-lg mt-10">
    <h1 class="text-3xl font-bold mb-6">🎮 Tambah Game Baru</h1>

    <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label for="nama_game" class="block mb-2 text-sm font-semibold">Nama Game</label>
            <input type="text" id="nama_game" name="nama_game" required
                class="w-full px-4 py-2 rounded bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <div>
            <label for="icon" class="block mb-2 text-sm font-semibold">Upload Gambar Game</label>
            <input type="file" id="icon" name="icon" accept="image/*" required
                class="w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0 file:text-sm file:font-semibold
                       file:bg-blue-600 file:text-white hover:file:bg-blue-700">
        </div>

        <div class="flex justify-between items-center pt-4">
            <a href="{{ route('games.index') }}" class="text-gray-400 hover:text-gray-200">← Kembali</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
