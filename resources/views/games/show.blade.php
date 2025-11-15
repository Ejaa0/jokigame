@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    {{-- Header --}}
    <div class="flex items-center gap-4 mb-6">
        @if ($game->icon)
            <img src="{{ asset('storage/' . $game->icon) }}" alt="{{ $game->nama_game }}" 
                 class="w-20 h-20 rounded-xl object-cover border border-gray-600">
        @endif
        <h1 class="text-4xl font-bold text-white">{{ $game->nama_game }}</h1>
    </div>

    {{-- Tombol tambah paket --}}
    <div class="mb-6">
        <a href="{{ route('paket_jokis.create', ['game_id' => $game->id]) }}"
           class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-4 py-2 rounded-lg transition">
            + Tambah Paket Joki
        </a>
    </div>

    {{-- Daftar paket --}}
    <div class="bg-gray-900 border border-gray-700 rounded-2xl shadow-lg p-6">
        <h2 class="text-2xl font-semibold text-yellow-400 mb-4">🔥 Daftar Paket Joki</h2>

        @if ($game->paketJokis && $game->paketJokis->count())
            <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-6">
                @foreach ($game->paketJokis as $paket)
                    <div class="bg-gray-800 rounded-xl p-5 border border-gray-700 hover:border-yellow-500 transition">
                        {{-- Gambar --}}
                        @if($paket->gambar)
                            <img src="{{ asset('storage/' . $paket->gambar) }}" 
                                 alt="{{ $paket->nama_paket }}"
                                 class="w-full h-40 object-cover rounded-lg mb-3 border border-gray-600">
                        @endif

                        <h3 class="text-lg font-bold mb-2 text-white">{{ $paket->nama_paket }}</h3>
                        <p class="text-gray-400 mb-3">{{ $paket->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                        <p class="text-yellow-400 font-semibold mb-4">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>

                        <div class="flex gap-2">
                            <a href="{{ route('paket_jokis.edit', $paket->id) }}"
                               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-center transition">
                                Edit Paket
                            </a>

                            <form action="{{ route('paket_jokis.destroy', $paket->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus paket ini?')" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg transition">
                                    Hapus Paket
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 italic">Belum ada paket joki untuk game ini.</p>
        @endif
    </div>

    <div class="mt-8">
        <a href="{{ route('games.index') }}" class="text-gray-400 hover:text-gray-200 text-sm">← Kembali ke daftar game</a>
    </div>
</div>
@endsection
