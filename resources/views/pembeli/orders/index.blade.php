@extends('layouts.pembeli')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold text-white mb-6">📜 History Order</h1>

    @if($orders->count())
        <div class="overflow-x-auto rounded-lg shadow-lg border border-gray-700">
            <table class="w-full text-sm text-gray-300">
                <thead class="bg-gray-800 text-gray-200 uppercase text-xs">
                    <tr>
                        
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">No. Telepon</th> <!-- Tambahan -->
                        <th class="px-4 py-3 text-left">Game</th>
                        <th class="px-4 py-3 text-left">Nama Pemesan</th>
                        <th class="px-4 py-3 text-left">Username</th>
                        <th class="px-4 py-3 text-left">Password</th>
                        <th class="px-4 py-3 text-left">Rank Awal</th>
                        <th class="px-4 py-3 text-left">Rank Tujuan</th>
                        <th class="px-4 py-3 text-left">Metode</th>
                        <th class="px-4 py-3 text-left">Bukti</th>
                        <th class="px-4 py-3 text-left">Harga</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders as $order)
                    <tr class="border-t border-gray-700 hover:bg-gray-800/50 transition">
                       
                        <td class="px-4 py-3 text-blue-400">{{ $order->email ?? '-' }}</td>
                        <td class="px-4 py-3 text-blue-400">{{ $order->no_telp ?? '-' }}</td> <!-- Tampilkan no_telp -->
                        <td class="px-4 py-3 font-medium text-white">{{ $order->game->nama_game ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $order->nama_pemesan }}</td>
                        <td class="px-4 py-3 text-blue-400">{{ $order->username_game }}</td>
                        <td class="px-4 py-3">{{ $order->password_game ? '******' : '-' }}</td>
                        <td class="px-4 py-3">{{ $order->rank_awal ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $order->rank_tujuan ?? '-' }}</td>
                        <td class="px-4 py-3 font-semibold">
                            <span class="bg-gray-700 px-2 py-1 rounded text-xs">{{ $order->metode_pembayaran ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($order->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $order->bukti_pembayaran) }}"
                                   class="text-blue-400 hover:underline"
                                   target="_blank">
                                    Lihat
                                </a>
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold text-green-400">
                            Rp {{ number_format($order->harga_total, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusColor = match($order->status) {
                                    'pending' => 'bg-yellow-500',
                                    'proses' => 'bg-blue-500',
                                    'selesai' => 'bg-green-500',
                                    'gagal' => 'bg-red-500',
                                    default => 'bg-gray-500'
                                };
                            @endphp
                            <span class="px-2 py-1 text-xs rounded text-white {{ $statusColor }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $order->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @else
        <p class="text-gray-400 text-center mt-6 italic">Belum ada order.</p>
    @endif
</div>
@endsection
