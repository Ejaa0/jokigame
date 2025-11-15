<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    // Halaman utama daftar game
    public function index()
    {
        $games = Game::with('paketJokis')->get();
        return view('pembeli.index', compact('games'));
    }

    // Lihat paket joki per game
    public function show(Game $game)
    {
        $game->load('paketJokis');
        return view('pembeli.show', compact('game'));
    }
}
