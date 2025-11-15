@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-3xl font-bold text-white mb-6">Dashboard Admin 🎮</h1>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Total Game -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-800 p-6 rounded-2xl shadow-lg hover:scale-105 transition transform duration-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold text-white">Total Game</h2>
                <span class="text-3xl">🕹️</span>
            </div>
            <p class="text-4xl font-bold text-white">{{ $totalGames ?? 0 }}</p>
            <a href="{{ route('games.index') }}" class="text-sm text-blue-200 underline mt-2 inline-block hover:text-blue-100">Kelola Game</a>
        </div>

        <!-- Total Order -->
        <div class="bg-gradient-to-br from-green-600 to-green-800 p-6 rounded-2xl shadow-lg hover:scale-105 transition transform duration-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold text-white">Total Order</h2>
                <span class="text-3xl">📦</span>
            </div>
            <p class="text-4xl font-bold text-white">{{ $totalOrders ?? 0 }}</p>
            <a href="{{ route('orders.index') }}" class="text-sm text-green-200 underline mt-2 inline-block hover:text-green-100">Lihat Order</a>
        </div>

        <!-- Total Pembayaran -->
        <div class="bg-gradient-to-br from-yellow-600 to-yellow-800 p-6 rounded-2xl shadow-lg hover:scale-105 transition transform duration-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold text-white">Total Pembayaran</h2>
                <span class="text-3xl">💳</span>
            </div>
            <p class="text-4xl font-bold text-white">Rp {{ number_format($totalPayments ?? 0, 0, ',', '.') }}</p>
            <a href="{{ route('payments.index') }}" class="text-sm text-yellow-200 underline mt-2 inline-block hover:text-yellow-100">Lihat Pembayaran</a>
        </div>
    </div>

    <!-- Tabel Order Terbaru -->
    <div class="bg-gray-800 p-6 rounded-2xl shadow-xl">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-white">Order Terbaru</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-gray-900 rounded-lg overflow-hidden">
                <thead class="bg-gray-700 text-gray-200">
                    <tr>
                        <th class="py-3 px-4 text-left">Game</th>
                        <th class="py-3 px-4 text-left">Email</th>
                        <th class="py-3 px-4 text-left">No. Telepon</th>
                        <th class="py-3 px-4 text-left">Nama Pemesan</th>
                        <th class="py-3 px-4 text-left">Username</th>
                        <th class="py-3 px-4 text-left">Password</th>
                        <th class="py-3 px-4 text-left">Rank Awal</th>
                        <th class="py-3 px-4 text-left">Rank Tujuan</th>
                        <th class="py-3 px-4 text-left">Metode Pembayaran</th>
                        <th class="py-3 px-4 text-left">Bukti</th>
                        <th class="py-3 px-4 text-left">Harga</th>
                        <th class="py-3 px-4 text-left">Status</th>
                        <th class="py-3 px-4 text-left">Tanggal Order</th>
                        <th class="py-3 px-4 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($latestOrders ?? [] as $order)
                    <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                        <td class="py-3 px-4">{{ $order->game->nama_game ?? '-' }}</td>
                        <td class="py-3 px-4">{{ $order->email ?? '-' }}</td>
                        <td class="py-3 px-4">{{ $order->no_telp && $order->no_telp != '-' ? $order->no_telp : 'Kosong' }}</td>
                        <td class="py-3 px-4">{{ $order->nama_pemesan }}</td>
                        <td class="py-3 px-4">{{ $order->username_game }}</td>

                        <!-- PASSWORD SHOW/HIDE -->
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <span id="pw-{{ $order->id }}">******</span>
                                <button onclick="togglePassword({{ $order->id }}, '{{ $order->password_game }}')" 
                                    class="text-blue-400 text-lg hover:text-blue-200">👁</button>
                            </div>
                        </td>

                        <td class="py-3 px-4">{{ $order->rank_awal ?? '-' }}</td>
                        <td class="py-3 px-4">{{ $order->rank_tujuan ?? '-' }}</td>
                        <td class="py-3 px-4">{{ $order->metode_pembayaran ?? '-' }}</td>
                        <td class="py-3 px-4">
                            @if ($order->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $order->bukti_pembayaran) }}"
                                   target="_blank"
                                   class="text-blue-400 hover:underline">Lihat</a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">Rp {{ number_format($order->harga_total, 0, ',', '.') }}</td>
                        <td class="py-3 px-4">
                            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status"
                                    onchange="this.form.submit()"
                                    class="bg-gray-800 border border-gray-600 text-sm rounded-lg px-2 py-1 text-white focus:ring-2 focus:ring-yellow-500">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                    <option value="in_progress" {{ $order->status == 'in_progress' ? 'selected' : '' }}>🔧 In Progress</option>
                                    <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>✅ Done</option>
                                    <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>❌ Canceled</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($order->tanggal_order)->format('d M Y H:i') }}</td>
                        <td class="py-3 px-4 flex gap-2">
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus order ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="14" class="text-center py-4 text-gray-400">Belum ada order masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SCRIPT SHOW/HIDE PASSWORD -->
<script>
function togglePassword(id, realPassword) {
    let pwSpan = document.getElementById("pw-" + id);
    if (pwSpan.innerText === "******") {
        pwSpan.innerText = realPassword;
    } else {
        pwSpan.innerText = "******";
    }
}
</script>

@endsection
