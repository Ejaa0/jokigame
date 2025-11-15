@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold mb-6">Daftar Semua Order</h1>

    @if($orders->count())
        <div class="overflow-x-auto">
            <table class="w-full table-auto border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border px-4 py-2">ID</th>
                        <th class="border px-4 py-2">Game</th>
                        <th class="border px-4 py-2">Paket</th>
                        <th class="border px-4 py-2">Nama Pemesan</th>
                        <th class="border px-4 py-2">Harga</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Tanggal Order</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="border px-4 py-2">{{ $order->id }}</td>
                        <td class="border px-4 py-2">{{ $order->game->nama_game ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $order->paketJoki->nama_paket ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $order->nama_pemesan }}</td>
                        <td class="border px-4 py-2">Rp {{ number_format($order->harga_total,0,',','.') }}</td>
                        <td class="border px-4 py-2 capitalize">{{ $order->status }}</td>
                        <td class="border px-4 py-2">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-500 hover:underline">Lihat</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @else
        <p class="text-gray-500 italic">Belum ada order.</p>
    @endif
</div>
@endsection
