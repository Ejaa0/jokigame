@extends('layouts.pembeli')

@section('content')
<div class="max-w-xl mx-auto px-6 py-10">
    {{-- Header Game & Paket --}}
    <h1 class="text-3xl font-bold text-white mb-3">
        Order Paket Joki - {{ $game->nama_game }} ({{ $paket->nama_paket }})
    </h1>

    {{-- Deskripsi Paket --}}
    <p class="text-gray-300 mb-6">
        {{ $paket->deskripsi ?? 'Tidak ada deskripsi untuk paket ini.' }}
    </p>

    <form action="{{ route('pembeli.orders.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-gray-900 p-6 rounded-xl border border-gray-700">
        @csrf

        {{-- Hidden Inputs --}}
        <input type="hidden" name="game_id" value="{{ $game->id }}">
        <input type="hidden" name="paket_id" value="{{ $paket->id }}">
        <input type="hidden" name="harga_total" value="{{ $paket->harga }}">

        {{-- Nama Pemesan --}}
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Nama Pemesan</label>
            <input type="text" name="nama_pemesan" value="{{ old('nama_pemesan') }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
            @error('nama_pemesan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- No. Telepon --}}
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">No. Telepon</label>
            <input type="text" name="no_telp" value="{{ old('no_telp') }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
            @error('no_telp')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Username Game --}}
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Username Game</label>
            <input type="text" name="username_game" value="{{ old('username_game') }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
            @error('username_game')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password Game --}}
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Password Game</label>
            <input type="text" name="password_game" value="{{ old('password_game') }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
            @error('password_game')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Rank hanya untuk Mobile Legends --}}
        @if(str_contains(strtolower($game->nama_game), 'mobile legend'))
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Rank Awal</label>
                <input type="text" name="rank_awal" value="{{ old('rank_awal') }}"
                       class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
                @error('rank_awal')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Rank Tujuan</label>
                <input type="text" name="rank_tujuan" value="{{ old('rank_tujuan') }}"
                       class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
                @error('rank_tujuan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        @endif

        {{-- Metode Pembayaran --}}
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Metode Pembayaran</label>
            <select id="metodePembayaran" name="metode_pembayaran"
                    class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" required>
                <option value="">-- Pilih Metode --</option>
                <option value="qris" {{ old('metode_pembayaran') == 'qris' ? 'selected' : '' }}>QRIS</option>
            </select>
            @error('metode_pembayaran')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Preview QRIS --}}
        <div id="qrisPreview" class="mb-6 hidden text-center">
            <p class="text-gray-300 mb-2">Scan QRIS berikut untuk melakukan pembayaran:</p>
            <img src="{{ asset('storage/metode_pembayaran/qrismark.jpeg') }}" 
                 alt="QRIS" 
                 class="w-96 h-96 object-contain mx-auto rounded-lg border border-gray-600">
        </div>

        {{-- Upload Bukti Pembayaran --}}
        <div class="mb-6">
            <label class="block text-gray-300 mb-2">Bukti Pembayaran</label>
            <input type="file" name="bukti_pembayaran"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" accept="image/*" required>
            @error('bukti_pembayaran')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga Total --}}
        <div class="mb-6">
            <label class="block text-gray-300 mb-2">Harga Total (Rp)</label>
            <input type="number" name="harga_total" value="{{ $paket->harga }}"
                   class="w-full p-2 rounded-lg bg-gray-800 text-white border border-gray-600" readonly>
            @error('harga_total')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex justify-between">
            <a href="{{ route('pembeli.games.show', ['game' => $game->id]) }}" 
               class="text-gray-400 hover:text-gray-200">← Kembali</a>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-5 py-2 rounded-lg">
                Buat Order
            </button>
        </div>
    </form>
</div>

{{-- Script untuk toggle QRIS --}}
<script>
    const select = document.getElementById('metodePembayaran');
    const preview = document.getElementById('qrisPreview');

    function toggleQRIS() {
        if(select.value === 'qris') {
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    }

    window.addEventListener('DOMContentLoaded', toggleQRIS);
    select.addEventListener('change', toggleQRIS);
</script>
@endsection
