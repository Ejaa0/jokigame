<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Game;
use App\Models\PaketJoki;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // ======== LIST ORDER PEMBELI ========
    public function index()
    {
        $orders = Order::with(['game', 'paket'])->latest()->paginate(10);
        return view('pembeli.orders.index', compact('orders'));
    }

    // ======== HALAMAN CREATE ORDER ========
    public function create(Game $game, PaketJoki $paket)
    {
        if ($paket->game_id !== $game->id) {
            abort(404);
        }

        return view('pembeli.orders.create', compact('game', 'paket'));
    }

    // ======== SIMPAN ORDER ========
    public function store(Request $request)
    {
        $game = Game::findOrFail($request->game_id);

        // VALIDASI
        $rules = [
            'game_id'       => 'required|exists:games,id',
            'paket_id'      => 'required|exists:paket_jokis,id',
            'nama_pemesan'  => 'required|string|max:255',
            'email'         => 'required|email',
            'no_telp'       => 'required|string|max:20',
            'username_game' => 'required|string|max:255',
            'password_game' => 'required|string|max:255',
            'metode_pembayaran' => 'required|string',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'harga_total'   => 'required|numeric|min:0',
        ];

        // Rank khusus Mobile Legends
        if (str_contains(strtolower($game->nama_game), 'mobile legend')) {
            $rules['rank_awal']   = 'required|string|max:255';
            $rules['rank_tujuan'] = 'required|string|max:255';
        }

        $validated = $request->validate($rules);

        // UPLOAD BUKTI PEMBAYARAN
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = time().'_'.$file->getClientOriginalName();
            $filepath = $file->storeAs('bukti_pembayaran', $filename, 'public');
            $validated['bukti_pembayaran'] = $filepath;
        }

        // STATUS DEFAULT
        $validated['status'] = 'pending';

        // SIMPAN ORDER
        Order::create($validated);

        return redirect()->route('pembeli.orders.index')
                         ->with('success', 'Order berhasil dibuat!');
    }

    // ======== DETAIL ORDER ========
    public function show(Order $order)
    {
        $order->load(['game', 'paket']);
        return view('pembeli.orders.show', compact('order'));
    }

    // ======== UPDATE STATUS BY ADMIN ========
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,done,canceled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;

        if ($request->status === 'done' && !$order->selesai_pada) {
            $order->selesai_pada = now();
        }

        $order->save();

        return back()->with('success', 'Status order berhasil diperbarui!');
    }

    // ======== HAPUS ORDER ========
    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // Hapus file bukti pembayaran jika ada
        if ($order->bukti_pembayaran && \Storage::disk('public')->exists($order->bukti_pembayaran)) {
            \Storage::disk('public')->delete($order->bukti_pembayaran);
        }

        $order->delete();

        return back()->with('success', 'Order berhasil dihapus!');
    }
}
