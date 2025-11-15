@extends('layouts.pembeli')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    {{-- Judul Halaman --}}
    <h1 class="text-4xl font-bold text-white mb-6">🎮 Daftar Game</h1>

    {{-- Grid daftar game --}}
    <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-6">
        @forelse ($games as $game)
            <div class="bg-gray-800 rounded-xl p-5 border border-gray-700 hover:border-yellow-500 transition duration-200">
                {{-- Gambar game --}}
                @if($game->icon)
                    <img src="{{ asset('storage/' . $game->icon) }}" 
                         alt="{{ $game->nama_game }}" 
                         class="w-full h-40 object-cover rounded-lg mb-3 border border-gray-600">
                @else
                    <div class="w-full h-40 flex items-center justify-center bg-gray-700 rounded-lg mb-3 text-gray-400">
                        Tidak ada gambar
                    </div>
                @endif

                {{-- Nama & Deskripsi game --}}
                <h3 class="text-xl font-bold text-white mb-2">{{ $game->nama_game }}</h3>
                <p class="text-gray-400 mb-4">{{ $game->deskripsi ?? 'Belum ada deskripsi.' }}</p>

                {{-- Tombol lihat paket joki --}}
                <a href="{{ route('pembeli.games.show', ['game' => $game->id]) }}"
                   class="block bg-yellow-500 hover:bg-yellow-600 text-black font-semibold text-center py-2 rounded-lg transition duration-200">
                    Lihat Paket Joki
                </a>
            </div>
        @empty
            <p class="text-gray-400 italic col-span-3">Belum ada game tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
