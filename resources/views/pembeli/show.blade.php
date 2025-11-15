@extends('layouts.pembeli')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 text-white">
    {{-- Header Game --}}
    <div class="flex flex-col md:flex-row items-center md:items-start md:space-x-6 mb-10">
        {{-- Gambar Game --}}
        @if($game->icon)
            <img src="{{ asset('storage/' . $game->icon) }}" 
                 alt="{{ $game->nama_game }}" 
                 class="w-40 h-40 object-cover rounded-2xl border border-gray-700 shadow-lg mb-4 md:mb-0">
        @else
            <div class="w-40 h-40 flex items-center justify-center rounded-2xl bg-gray-700 mb-4 md:mb-0">
                <span class="text-gray-400">No Image</span>
            </div>
        @endif

        {{-- Nama dan Deskripsi Singkat --}}
        <div>
            <h1 class="text-5xl font-extrabold mb-3 tracking-wide">
                🎮 {{ $game->nama_game }}
            </h1>
            <p class="text-gray-400 max-w-2xl">
                {{ $game->deskripsi ?? 'Belum ada deskripsi untuk game ini.' }}
            </p>
        </div>
    </div>

    {{-- Daftar Paket Joki --}}
    <h2 class="text-2xl font-bold mb-4 border-b border-gray-700 pb-2">
        📦 Pilihan Paket Joki untuk {{ $game->nama_game }}
    </h2>

    <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-6 mb-10">
        @forelse ($game->paketJokis as $paket)
            <div class="bg-gray-800 rounded-2xl shadow-lg p-6 hover:scale-105 transition-transform duration-300">
                <h3 class="text-xl font-semibold mb-2">{{ $paket->nama_paket }}</h3>
                <p class="text-gray-400 text-sm mb-3">{{ $paket->deskripsi }}</p>
                <p class="text-green-400 font-bold text-lg mb-4">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>

                <a href="{{ route('pembeli.orders.create', ['game' => $game->id, 'paket' => $paket->id]) }}"
                   class="block bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg text-sm font-medium text-center">
                    Pilih Paket Ini
                </a>
            </div>
        @empty
            <p class="text-gray-400 col-span-3">Belum ada paket joki untuk game ini.</p>
        @endforelse
    </div>

    {{-- Tombol Kembali --}}
    <div class="mt-10 text-center">
        <a href="{{ route('pembeli.index') }}"
           class="inline-block bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-all">
            ⬅️ Kembali ke Daftar Game
        </a>
    </div>
</div>
@endsection
