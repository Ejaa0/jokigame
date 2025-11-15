<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::latest()->paginate(10);
        return view('games.index', compact('games'));
    }

    public function create()
    {
        return view('games.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_game' => 'required|string|max:255',
            'icon' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = [
            'nama_game' => $request->nama_game,
        ];

        // Simpan file gambar ke storage/public/icons
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('icons', 'public');
        }

        Game::create($data);

        return redirect()->route('games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function show(Game $game)
    {
        return view('games.show', compact('game'));
    }

    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'nama_game' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = [
            'nama_game' => $request->nama_game,
        ];

        if ($request->hasFile('icon')) {
            // Hapus file lama jika ada
            if ($game->icon && Storage::disk('public')->exists($game->icon)) {
                Storage::disk('public')->delete($game->icon);
            }

            $data['icon'] = $request->file('icon')->store('icons', 'public');
        }

        $game->update($data);

        return redirect()->route('games.index')->with('success', 'Game berhasil diperbarui!');
    }

    public function destroy(Game $game)
    {
        // Hapus file icon jika ada
        if ($game->icon && Storage::disk('public')->exists($game->icon)) {
            Storage::disk('public')->delete($game->icon);
        }

        $game->delete();

        return redirect()->route('games.index')->with('success', 'Game berhasil dihapus!');
    }
}
