<?php

namespace App\Http\Controllers;

use App\Models\PaketJoki;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketJokiController extends Controller
{
    // Form tambah paket joki
    public function create(Request $request)
    {
        $game = Game::findOrFail($request->get('game_id'));
        return view('paket_jokis.create', compact('game'));
    }

    // Simpan paket joki baru
    public function store(Request $request)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $gambarPath = $request->file('gambar') ? $request->file('gambar')->store('paket_jokis', 'public') : null;

        PaketJoki::create([
            'game_id' => $request->game_id,
            'nama_paket' => $request->nama_paket,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('games.show', $request->game_id)
                         ->with('success', '✅ Paket joki berhasil ditambahkan!');
    }

    // Form edit paket joki
    public function edit($id)
    {
        $paket = PaketJoki::findOrFail($id);
        $game = $paket->game;
        return view('paket_jokis.edit', compact('paket', 'game'));
    }

    // Update paket joki
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $paket = PaketJoki::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($paket->gambar && Storage::disk('public')->exists($paket->gambar)) {
                Storage::disk('public')->delete($paket->gambar);
            }
            $paket->gambar = $request->file('gambar')->store('paket_jokis', 'public');
        }

        $paket->update([
            'nama_paket' => $request->nama_paket,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'gambar' => $paket->gambar,
        ]);

        return redirect()->route('games.show', $paket->game_id)
                         ->with('success', '✏️ Paket joki berhasil diperbarui!');
    }

    // Hapus paket joki
    public function destroy($id)
    {
        $paket = PaketJoki::findOrFail($id);

        if ($paket->gambar && Storage::disk('public')->exists($paket->gambar)) {
            Storage::disk('public')->delete($paket->gambar);
        }

        $gameId = $paket->game_id;
        $paket->delete();

        return redirect()->route('games.show', $gameId)
                         ->with('success', '🗑️ Paket joki berhasil dihapus!');
    }
}
