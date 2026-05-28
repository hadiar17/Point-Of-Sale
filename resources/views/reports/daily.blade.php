@extends('layouts.app')
@section('title', 'Laporan Harian')
@section('page-title', 'Laporan Harian')

@section('content')
<form method="GET" class="flex gap-3 mb-6 bg-white border rounded-xl p-4 items-end">
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal</label>
        <input type="date" name="date" value="{{ $date }}" class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg">Tampilkan</button>
    <a href="{{ route('reports.daily', ['date' => today()->format('Y-m-d')]) }}"
       class="px-4 py-2 border text-sm rounded-lg text-gray-600 hover:bg-gray-50">Hari Ini</a>
</form>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border p-4">
        <div class="text-xs text-gray-500 mb-1">Total Pendapatan</div>
        <div class="text-xl font-bold">Rp {{ number_format($summary['total'],0,',','.') }}</div>
    </div>
    <div class="bg-white rounded-xl border p-4">
        <div class="text-xs text-gray-500 mb-1">Jumlah Transaksi</div>
        <div class="text-xl font-bold text-blue-600">{{ $summary['count'] }}</div>
    </div>
    <div class="bg-white rounded-xl border p-4 col-span-2">
        <div class="text-xs text-gray-500 mb-2">Per Metode Pembayaran</div>
        <div class="flex flex-wrap gap-2">
            @forelse($summary['by_method'] as $method => $total)
            <div class="text-xs bg-gray-100 rounded-lg px-2 py-1">
                <span class="text-gray-500 uppercase">{{ $method }}</span>
                <span class="font-semibold ml-1">Rp {{ number_format($total,0,',','.') }}</span>
            </div>
            @empty
            <span class="text-xs text-gray-400">Tidak ada</span>
            @endforelse
        </div>
    </div>
</div>

{{-- Tabel Transaksi --}}
<div class="bg-white rounded-xl border overflow-hidden">
    <div class="px-4 py-3 border-b">
        <h3 class="font-semibold text-gray-800">Rincian Transaksi — {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-2 font-medium text-gray-600">No. Order</th>
                <th class="text-left px-4 py-2 font-medium text-gray-600">Meja</th>
                <th class="text-left px-4 py-2 font-medium text-gray-600">Kasir</th>
                <th class="text-center px-4 py-2 font-medium text-gray-600">Item</th>
                <th class="text-left px-4 py-2 font-medium text-gray-600">Metode</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600">Total</th>
                <th class="text-left px-4 py-2 font-medium text-gray-600">Jam Bayar</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2">
                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline font-medium">
                        {{ $order->order_number }}
                    </a>
                </td>
                <td class="px-4 py-2 text-gray-600">{{ $order->table?->name ?? ucfirst($order->type) }}</td>
                <td class="px-4 py-2 text-gray-600">{{ $order->user->name }}</td>
                <td class="px-4 py-2 text-center">{{ $order->items->count() }}</td>
                <td class="px-4 py-2">
                    <span class="text-xs bg-gray-100 px-2 py-0.5 rounded uppercase font-medium">
                        {{ $order->payment_method }}
                    </span>
                </td>
                <td class="px-4 py-2 text-right font-semibold">Rp {{ number_format($order->total_amount,0,',','.') }}</td>
                <td class="px-4 py-2 text-gray-400 text-xs">{{ $order->paid_at?->format('H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada transaksi pada tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
        @if($orders->count())
        <tfoot class="bg-gray-50 border-t-2 font-semibold">
            <tr>
                <td colspan="5" class="px-4 py-2 text-gray-700">TOTAL ({{ $orders->count() }} transaksi)</td>
                <td class="px-4 py-2 text-right text-blue-600">
                    Rp {{ number_format($summary['total'],0,',','.') }}
                </td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
@endsection