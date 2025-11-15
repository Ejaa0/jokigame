<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;

class AdminController extends Controller
{
    public function index()
    {
        // Hitung total game
        $totalGames = Game::count();

        // Hitung total order
        $totalOrders = Order::count();

        // Hitung total pembayaran dari harga_total
        $totalPayments = Order::sum('harga_total');

        // Ambil 5 order terbaru
        $latestOrders = Order::with('game')->latest()->take(5)->get();

        // Kirim ke view
        return view('admin.index', compact(
            'totalGames',
            'totalOrders',
            'totalPayments',
            'latestOrders'
        ));
    }
}
