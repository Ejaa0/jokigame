@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-white mb-6 flex items-center">
        🎮 <span class="ml-2">Daftar Game</span>
    </h1>

    {{-- Tombol Tambah Game --}}
    <div class="mb-6">
        <a href="{{ route('games.create') }}" 
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl shadow-md transition">
            + Tambah Game
        </a>
    </div>

    {{-- Jika ada data --}}
    @if ($games->count())
        <div class="bg-gray-900 rounded-2xl shadow-lg overflow-hidden border border-gray-700">
            <table class="min-w-full text-gray-200">
                <thead class="bg-gray-800 text-gray-100 uppercase text-sm">
                    <tr>
                        <th class="py-3 px-5 text-left">#</th>
                        <th class="py-3 px-5 text-left">Nama Game</th>
                        <th class="py-3 px-5 text-left">Icon</th>
                        <th class="py-3 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($games as $game)
                        <tr class="border-b border-gray-700 hover:bg-gray-800 transition">
                            <td class="py-3 px-5">{{ $loop->iteration }}</td>
                            <td class="py-3 px-5 font-semibold">{{ $game->nama_game }}</td>
                            <td class="py-3 px-5">
                                @if ($game->icon)
                                    <img src="{{ asset('storage/' . $game->icon) }}" alt="icon" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <span class="text-gray-500 italic">Tidak ada</span>
                                @endif
                            </td>
                            <td class="py-3 px-5 text-center space-x-3">
                                {{-- Tombol Show --}}
                                <a href="{{ route('games.show', $game->id) }}" 
                                   class="text-blue-400 hover:text-blue-300 font-medium transition">Show</a>

                                {{-- Tombol Edit --}}
                                <a href="{{ route('games.edit', $game->id) }}" 
                                   class="text-yellow-400 hover:text-yellow-300 font-medium transition">Edit</a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('games.destroy', $game->id) }}" 
                                      method="POST" 
                                      class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus game ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-400 font-medium transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4">
                {{ $games->links() }}
            </div>
        </div>
    @else
        <p class="text-gray-400 text-center mt-10 italic">Belum ada game yang ditambahkan.</p>
    @endif
</div>
@endsection
