@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold text-white mb-6">Order Paket Joki</h1>

    <form action="{{ route('pembeli.orders.store') }}" method="POST" class="bg-gray-900 p-6 rounded-xl border border-gray-700">
        @csrf

        <input type="hidden" name="game_id" value="{{ $game->id }}">

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Nama Pemesan</label>
            <input type="text" name="nama_pemesan" class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Username Game</label>
            <input type="text" name="username_game" class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Password Game</label>
            <input type="password" name="password_game" class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Rank Awal</label>
            <input type="text" name="rank_awal" class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Rank Tujuan</label>
            <input type="text" name="rank_tujuan" class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('pembeli.index') }}" class="text-gray-400 hover:text-gray-200">← Kembali</a>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-5 py-2 rounded-lg">
                Pesan Sekarang
            </button>
        </div>
    </form>
</div>
@endsection
