@extends('layouts.app')
@section('title', 'Daftar Order')
@section('page-title', 'Daftar Order')

@section('content')
{{-- Filter --}}
<form method="GET" class="flex flex-wrap gap-2 mb-5">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="No. order / meja..."
           class="border rounded-lg px-3 py-2 text-sm w-48">
    <select name="status" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        @foreach(['pending'=>'Pending','confirmed'=>'Confirmed','preparing'=>'Preparing','ready'=>'Ready','served'=>'Served','paid'=>'Paid','cancelled'=>'Cancelled'] as $val=>$label)
        <option value="{{ $val }}" {{ request('status')===$val?'selected':'' }}>{{ $label }}</option>
        @endforeach
    </select>
    <input type="date" name="date" value="{{ request('date') }}"
           class="border rounded-lg px-3 py-2 text-sm">
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Filter</button>
    <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg">Reset</a>

    @can('create orders')
    <a href="{{ route('orders.create') }}"
       class="ml-auto px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
        + Buat Order
    </a>
    @endcan
</form>

{{-- Highlight: order ready butuh diantar --}}
@php $readyOrders = $orders->where('status', 'ready'); @endphp
@if($readyOrders->count() > 0)
<div class="bg-teal-50 border border-teal-200 rounded-xl px-4 py-3 mb-4 flex items-center gap-3">
    <span class="text-2xl">🍽️</span>
    <div>
        <div class="font-semibold text-teal-800">{{ $readyOrders->count() }} order siap diantarkan!</div>
        <div class="text-xs text-teal-600">Tandai sebagai "Served" setelah diantar ke meja.</div>
    </div>
</div>
@endif

<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">No. Order</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Meja / Tipe</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Petugas</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Item</th>
                <th class="text-right px-4 py-3 font-medium text-gray-600">Total</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Waktu</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50 {{ $order->status === 'ready' ? 'bg-teal-50/50' : '' }}">
                <td class="px-4 py-3 font-medium text-gray-800">{{ $order->order_number }}</td>
                <td class="px-4 py-3 text-gray-600">
                    @if($order->table)
                        🪑 Meja {{ $order->table->name }}
                    @else
                        {{ $order->type === 'takeaway' ? '🥡 Takeaway' : '🛵 Delivery' }}
                    @endif
                </td>
                <td class="px-4 py-3 text-gray-600">{{ $order->user->name }}</td>
                <td class="px-4 py-3 text-center text-gray-600">{{ $order->items->count() }}</td>
                <td class="px-4 py-3 text-right font-semibold">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </td>
                <td class="px-4 py-3 text-center">
                    @php
                        $colors = [
                            'pending'   => 'bg-yellow-100 text-yellow-700',
                            'confirmed' => 'bg-purple-100 text-purple-700',
                            'preparing' => 'bg-blue-100 text-blue-700',
                            'ready'     => 'bg-teal-100 text-teal-700',
                            'served'    => 'bg-indigo-100 text-indigo-700',
                            'paid'      => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-600',
                        ];
                        $icons = [
                            'pending'   => '⏳',
                            'confirmed' => '✅',
                            'preparing' => '🔥',
                            'ready'     => '🍽️',
                            'served'    => '🪑',
                            'paid'      => '💰',
                            'cancelled' => '❌',
                        ];
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $colors[$order->status] ?? '' }}">
                        {{ $icons[$order->status] ?? '' }} {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-400 text-xs">{{ $order->created_at->format('d/m H:i') }}</td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-1 flex-wrap">
                        <a href="{{ route('orders.show', $order) }}"
                           class="text-blue-600 hover:underline text-xs">Detail</a>

                        {{-- ✅ TOMBOL SERVED: muncul saat status = ready, untuk waiter/kasir --}}
                        @if($order->status === 'ready')
                        @canany(['edit orders', 'process payments'])
                        <form method="POST" action="{{ route('orders.served', $order) }}">
                            @csrf
                            <button type="submit"
                                    class="text-xs px-2 py-1 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium">
                                🍽️ Served
                            </button>
                        </form>
                        @endcanany
                        @endif

                        {{-- Tombol Bayar: muncul saat served --}}
                        @if($order->status === 'served')
                        @can('process payments')
                        <a href="{{ route('pos.show', $order) }}"
                           class="text-xs px-2 py-1 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                            💳 Bayar
                        </a>
                        @endcan
                        @endif

                        {{-- Tombol Batalkan --}}
                        @if(in_array($order->status, ['pending', 'confirmed']))
                        @can('cancel orders')
                        <form method="POST" action="{{ route('orders.cancel', $order) }}"
                              onsubmit="return confirm('Batalkan order ini?')">
                            @csrf
                            <button class="text-xs text-red-500 hover:underline">Batal</button>
                        </form>
                        @endcan
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-10 text-center text-gray-400">Tidak ada order.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection