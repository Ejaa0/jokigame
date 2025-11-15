@extends('layouts.pembeli')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">

    {{-- Tombol kembali --}}
    <a href="{{ route('pembeli.index') }}" class="text-gray-400 hover:text-gray-200 mb-6 inline-block">
        ← Kembali ke daftar game
    </a>

    {{-- Info Game --}}
    <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 mb-8">
        <div class="flex flex-col md:flex-row items-start gap-6">
            {{-- Gambar Game --}}
            @if ($game->icon)
                <img src="{{ asset('storage/' . $game->icon) }}" 
                     alt="{{ $game->nama_game }}" 
                     class="w-60 h-60 object-cover rounded-lg border border-gray-600">
            @else
                <div class="w-60 h-60 flex items-center justify-center bg-gray-700 text-gray-400 rounded-lg border border-gray-600">
                    Tidak ada gambar
                </div>
            @endif

            {{-- Deskripsi --}}
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-white mb-2">{{ $game->nama_game }}</h1>
                <p class="text-gray-300 mb-4">{{ $game->deskripsi ?? 'Belum ada deskripsi untuk game ini.' }}</p>
            </div>
        </div>
    </div>

    {{-- Daftar Paket Joki --}}
    <h2 class="text-2xl font-semibold text-white mb-4">🎯 Pilih Paket Joki</h2>

    <div class="grid md:grid-cols-2 gap-6">
        @forelse ($game->paketJokis as $paket)
            <div class="bg-gray-800 rounded-xl p-5 border border-gray-700 hover:border-yellow-500 transition duration-200">
                <h3 class="text-xl font-bold text-white mb-2">{{ $paket->nama_paket }}</h3>
                <p class="text-gray-400 mb-3">{{ $paket->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                <p class="text-yellow-400 font-semibold mb-4">💰 Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>

                {{-- Tombol pesan --}}
                <a href="{{ route('pembeli.orders.create', ['game' => $game->id]) }}"
                   class="block bg-yellow-500 hover:bg-yellow-600 text-black font-semibold text-center py-2 rounded-lg transition duration-200">
                    Pesan Paket Ini
                </a>
            </div>
        @empty
            <p class="text-gray-400 italic">Belum ada paket joki untuk game ini.</p>
        @endforelse
    </div>

</div>
@endsection
